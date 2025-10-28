<?php

namespace App\Http\Controllers;

use App\Models\Financial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialController extends Controller
{
    /* =======================
     * Currency Helpers
     * Base data di DB = IDR
     * ======================= */
    private function currencyMap(): array
    {
        // Ganti ke sumber kurs lain jika perlu (ENV/API/DB)
        return [
            'IDR' => ['rate' => 1,     'symbol' => 'Rp'],
            'USD' => ['rate' => 15500, 'symbol' => '$'],
            'EUR' => ['rate' => 17000, 'symbol' => '€'],
        ];
    }

    private function resolveCurrency(?string $ccy): array
    {
        $map = $this->currencyMap();
        $ccy = strtoupper($ccy ?: 'IDR');
        if (!array_key_exists($ccy, $map)) $ccy = 'IDR';
        return ['ccy' => $ccy, 'rate' => $map[$ccy]['rate'], 'symbol' => $map[$ccy]['symbol']];
    }

    /* =======================
     * Table
     * ======================= */
    public function index(Request $req)
    {
        $company  = $req->company;
        $year     = $req->year;
        $search   = $req->search;
        $orderKey = $req->get('order', 'newest');
        $dir      = $orderKey === 'oldest' ? 'asc' : 'desc';

        ['ccy'=>$ccy,'rate'=>$rate,'symbol'=>$symbol] = $this->resolveCurrency($req->get('ccy'));

        $q = Financial::query();
        if ($company) $q->where('company', $company);
        if ($year)    $q->where('year', $year);

        if ($search) {
            $raw = trim($search);
            $q->where(function ($w) use ($raw) {
                $w->where('company', 'like', "%{$raw}%")
                  ->orWhere('year', 'like', "%{$raw}%");
            });
        }

        $financials = $q->orderBy('year', $dir)->paginate(12)->withQueryString();

        $companies = Financial::select('company')->distinct()->orderBy('company')->pluck('company');
        $years     = Financial::select('year')->distinct()->orderBy('year')->pluck('year');

        $stats = [
            'total'     => Financial::count(),
            'companies' => $companies->count(),
            'min_year'  => (int) Financial::min('year'),
            'max_year'  => (int) Financial::max('year'),
        ];

        return view('financials.index', compact(
            'financials','companies','years','company','year','search','stats','orderKey','ccy','rate','symbol'
        ));
    }

    public function create() { return view('financials.create'); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'company'         => 'required|string|max:191',
            'year'            => 'required|integer|min:2000|max:2100',
            'revenue_idr'     => 'required|numeric|min:0',
            'ebitda_idr'      => 'required|numeric|min:0',
            'net_profit_idr'  => 'required|numeric',
        ]);
        $data['ebitda_margin_pct']     = $data['revenue_idr'] ? ($data['ebitda_idr']/$data['revenue_idr'])*100 : 0;
        $data['net_profit_margin_pct'] = $data['revenue_idr'] ? ($data['net_profit_idr']/$data['revenue_idr'])*100 : 0;

        Financial::create($data);
        return redirect()->route('financials.index')->with('success','Data berhasil ditambahkan.');
    }

    public function edit(Financial $financial) { return view('financials.edit', compact('financial')); }

    public function update(Request $r, Financial $financial)
    {
        $data = $r->validate([
            'company'         => 'required|string|max:191',
            'year'            => 'required|integer|min:2000|max:2100',
            'revenue_idr'     => 'required|numeric|min:0',
            'ebitda_idr'      => 'required|numeric|min:0',
            'net_profit_idr'  => 'required|numeric',
        ]);
        $data['ebitda_margin_pct']     = $data['revenue_idr'] ? ($data['ebitda_idr']/$data['revenue_idr'])*100 : 0;
        $data['net_profit_margin_pct'] = $data['revenue_idr'] ? ($data['net_profit_idr']/$data['revenue_idr'])*100 : 0;

        $financial->update($data);
        return redirect()->route('financials.index')->with('success','Data berhasil diperbarui.');
    }

    public function destroy(Financial $financial)
    {
        $financial->delete();
        return back()->with('success','Data berhasil dihapus.');
    }

    /* =======================
     * Chart
     * ======================= */
    public function chart(Request $req)
    {
        $companies = Financial::select('company')->distinct()->orderBy('company')->pluck('company');
        $years     = Financial::select('year')->distinct()->orderBy('year')->pluck('year');
        return view('financials.chart', compact('companies','years'));
    }

    /**
     * Compare BY COMPANY:
     * - metric: single (revenue_idr|ebitda_idr|net_profit_idr|ebitda_margin_pct|net_profit_margin_pct)
     * - companies[]: list nama (optional; default semua)
     * - year: null -> X=years, dataset=perusahaan. year!=null -> X=companies, dataset=1
     * - currency berlaku hanya untuk metric uang; % margin tidak dikonversi.
     */
    public function chartData(Request $req)
    {
        // currency
        $map = $this->currencyMap();
        $ccy = strtoupper($req->get('ccy', 'IDR'));
        if (!isset($map[$ccy])) $ccy = 'IDR';
        $rate   = $map[$ccy]['rate'];
        $symbol = $map[$ccy]['symbol'];

        $year      = $req->get('year');                          // null = all
        $metric    = $req->get('metric', 'revenue_idr');         // single metric
        $companies = $req->get('companies', []);                 // array

        $allowed = [
            'revenue_idr','ebitda_idr','net_profit_idr',
            'ebitda_margin_pct','net_profit_margin_pct'
        ];
        if (!in_array($metric, $allowed)) {
            return response()->json(['error'=>'Invalid metric'], 422);
        }
        $isPct = str_ends_with($metric, 'pct');

        // YEAR KOSONG -> dataset per company, X = years
        if (!$year) {
            $companyList = !empty($companies)
                ? collect($companies)->unique()->values()
                : Financial::select('company')->distinct()->orderBy('company')->pluck('company');

            $allYears = Financial::select('year')->distinct()->orderBy('year')->pluck('year')->values();

            $series = [];
            foreach ($companyList as $comp) {
                $q = Financial::where('company', $comp);
                $select = $isPct
                    ? DB::raw("year, AVG($metric) as val")
                    : DB::raw("year, SUM($metric) as val");

                $rows = $q->select($select)->groupBy('year')->orderBy('year')->get()->keyBy('year');

                $data = $allYears->map(function($y) use ($rows,$isPct,$rate){
                    $v = $rows->has($y) ? (float) $rows[$y]->val : 0.0;
                    if (!$isPct) $v = $v / $rate;   // convert currency
                    return round($v, 2);
                });

                $series[] = ['label' => $comp, 'data' => $data];
            }

            return response()->json([
                'labels' => $allYears,
                'series' => $series,
                'isPct'  => $isPct,
                'symbol' => $symbol,
            ]);
        }

        // YEAR TERISI -> X = companies, dataset tunggal
        $q = Financial::where('year', $year);
        if (!empty($companies)) $q->whereIn('company', $companies);

        $rows = $q->select('company', DB::raw("$metric as val"))
                  ->orderBy('company')->get()->keyBy('company');

        $companyList = !empty($companies)
            ? collect($companies)->unique()->sort()->values()
            : Financial::where('year',$year)->select('company')->distinct()->orderBy('company')->pluck('company');

        $data = $companyList->map(function($c) use ($rows,$isPct,$rate){
            $v = $rows->has($c) ? (float) $rows[$c]->val : 0.0;
            if (!$isPct) $v = $v / $rate; // convert currency
            return round($v, 2);
        });

        return response()->json([
            'labels' => $companyList,
            'series' => [[ 'label' => strtoupper(str_replace('_',' ',$metric)), 'data'=>$data ]],
            'isPct'  => $isPct,
            'symbol' => $symbol,
        ]);
    }
}
