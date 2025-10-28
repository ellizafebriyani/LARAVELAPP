@extends('layout')

@section('content')
<div class="box">
  <h4 class="fw-bold mb-3">Performance Visualization</h4>

  <div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
      <label class="form-label">Companies (checklist)</label>
      <div id="companyList" class="form-control p-2" style="height:240px; overflow:auto;">
        @foreach($companies as $i => $c)
          <div class="form-check">
            <input class="form-check-input cmp" type="checkbox" value="{{ $c }}" id="cmp{{ $i }}" {{ $i < 3 ? 'checked' : '' }}>
            <label class="form-check-label w-100 text-truncate" for="cmp{{ $i }}">{{ $c }}</label>
          </div>
        @endforeach
      </div>
      <div class="mt-2 d-flex gap-2">
        <button id="btnSelectAll" type="button" class="btn btn-sm btn-outline-secondary">Select All</button>
        <button id="btnClear" type="button" class="btn btn-sm btn-outline-secondary">Clear</button>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <label class="form-label">Year</label>
      <select id="year" class="form-select">
        <option value="">All Years</option>
        @foreach($years as $y)
          <option value="{{ $y }}">{{ $y }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-6 col-md-3">
      <label class="form-label">Currency</label>
      <select id="ccy" class="form-select">
        <option value="IDR">IDR (Rp)</option>
        <option value="USD">USD ($)</option>
        <option value="EUR">EUR (€)</option>
      </select>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
      <label class="form-label">Metric</label>
      <select id="metric" class="form-select">
        <option value="revenue_idr">Revenue</option>
        <option value="ebitda_idr">EBITDA</option>
        <option value="net_profit_idr">Net Profit</option>
        <option value="ebitda_margin_pct">EBITDA Margin (%)</option>
        <option value="net_profit_margin_pct">Net Profit Margin (%)</option>
      </select>
    </div>
    <div class="col-12 col-md-6 d-flex align-items-end gap-2">
      <button id="applyBtn" class="btn btn-primary">Apply</button>
      <button id="resetBtn" class="btn btn-secondary">Reset Filters</button>
    </div>
  </div>

  <div class="chart-wrap">
    <div class="chart-panel">
      <canvas id="chart"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chart;
let currencySymbol = 'Rp';

const fmtNumber = (v)=> new Intl.NumberFormat('id-ID').format(Math.round(v));
const fmtMoney  = (v)=> currencySymbol + ' ' + fmtNumber(v);
function color(i){
  const c = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#84cc16','#f43f5e','#a855f7','#22c55e'];
  return c[i % c.length];
}
function getSelectedCompanies(){
  const sel = [...document.querySelectorAll('.cmp:checked')].map(b=>b.value);
  if (sel.length) return sel;
  // default pilih 3 pertama bila kosong
  const first3 = [...document.querySelectorAll('.cmp')].slice(0,3);
  first3.forEach(b=> b.checked=true);
  return first3.map(b=> b.value);
}

function buildChart(cfg){
  const ctx = document.getElementById('chart').getContext('2d');
  if (chart) chart.destroy();

  const datasets = cfg.series.map((s,i)=>({
    label: s.label,    // nama perusahaan
    data:  s.data,
    borderColor: color(i),
    backgroundColor: color(i),
    fill: false,
    borderWidth: 2.5,
    pointRadius: 3.5,
    tension: .35,
    yAxisID: cfg.isPct ? 'yPct' : 'yMoney'
  }));

  chart = new Chart(ctx,{
    type:'line',
    data:{ labels: cfg.labels, datasets },
    options:{
      maintainAspectRatio:false,
      interaction:{ mode:'nearest', intersect:false },
      elements:{ line:{ borderJoinStyle:'round' } },
      scales:{
        yMoney:{ type:'linear', position:'left', display: !cfg.isPct,
          ticks:{ padding:4, callback:(v)=> fmtMoney(v) } },
        yPct:{ type:'linear', position:'right', display: cfg.isPct,
          grid:{ drawOnChartArea:false }, min:0, max:100,
          ticks:{ padding:4, callback:(v)=> v+'%' } },
        x:{ ticks:{ autoSkip:true, maxRotation:0, padding:4 } }
      },
      plugins:{
        legend:{ display:true, position:'top' },
        tooltip:{ callbacks:{ label:(ctx)=>{
          const v = ctx.parsed.y;
          return ctx.dataset.label + ': ' + (cfg.isPct ? v.toFixed(2)+' %' : fmtMoney(v));
        }}}
      },
      responsive:true
    }
  });
}

async function loadData(){
  const year     = document.getElementById('year').value;
  const ccy      = document.getElementById('ccy').value;
  const metric   = document.getElementById('metric').value;
  const companies= getSelectedCompanies();

  const url = new URL('{{ route('financials.chartData') }}', window.location.origin);
  if (year) url.searchParams.set('year', year);
  url.searchParams.set('ccy', ccy);
  url.searchParams.set('metric', metric);
  companies.forEach(c => url.searchParams.append('companies[]', c));

  const res = await fetch(url);
  const json = await res.json();
  currencySymbol = json.symbol || 'Rp';

  buildChart({ labels: json.labels, series: json.series, isPct: json.isPct });
}

// Buttons
document.getElementById('applyBtn').addEventListener('click', e=>{ e.preventDefault(); loadData(); });
document.getElementById('resetBtn').addEventListener('click', e=>{
  e.preventDefault();
  document.querySelectorAll('.cmp').forEach((b,i)=> b.checked = i < 3);
  document.getElementById('year').value = '';
  document.getElementById('ccy').value  = 'IDR';
  document.getElementById('metric').value = 'revenue_idr';
  loadData();
});
document.getElementById('btnSelectAll').addEventListener('click', ()=>{
  document.querySelectorAll('.cmp').forEach(b=> b.checked = true);
});
document.getElementById('btnClear').addEventListener('click', ()=>{
  document.querySelectorAll('.cmp').forEach(b=> b.checked = false);
});

// Init
loadData();
</script>
@endsection
