@extends('layout')

@section('content')
<div class="box">
  <h4 class="fw-bold mb-3">Data Keuangan Perusahaan</h4>

  <div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
      <div class="p-3 rounded text-white" style="background:linear-gradient(135deg,#5b7cfa,#7f5cf0);">
        Total Records
        <h3 class="m-0">{{ $stats['total'] }}</h3>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="p-3 rounded text-white" style="background:linear-gradient(135deg,#5b7cfa,#7f5cf0);">
        Companies
        <h3 class="m-0">{{ $stats['companies'] }}</h3>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="p-3 rounded text-white" style="background:linear-gradient(135deg,#5b7cfa,#7f5cf0);">
        Years Range
        <h3 class="m-0">{{ $stats['min_year'] }}–{{ $stats['max_year'] }}</h3>
      </div>
    </div>
  </div>

  <form class="row g-3 align-items-end mb-3 filter-row" method="GET">
    <div class="col-12 col-md-3">
      <label class="form-label mb-0">Filter Company</label>
      <select name="company" class="form-select">
        <option value="">All Companies</option>
        @foreach($companies as $c)
          <option value="{{ $c }}" {{ request('company')==$c?'selected':'' }}>{{ $c }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label mb-0">Filter Year</label>
      <select name="year" class="form-select">
        <option value="">All Years</option>
        @foreach($years as $y)
          <option value="{{ $y }}" {{ request('year')==$y?'selected':'' }}>{{ $y }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-12 col-md-3">
      <label class="form-label mb-0">Search (Company / Year)</label>
      <input name="search" class="form-control" placeholder="e.g. Astra atau 2021" value="{{ request('search') }}">
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label mb-0">Order By</label>
      <select name="order" class="form-select">
        <option value="newest" {{ $orderKey=='newest'?'selected':'' }}>Newest First</option>
        <option value="oldest" {{ $orderKey=='oldest'?'selected':'' }}>Oldest First</option>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label mb-0">Currency</label>
      <select name="ccy" class="form-select">
        @php $reqCcy = request('ccy', $ccy ?? 'IDR'); @endphp
        <option value="IDR" {{ $reqCcy=='IDR'?'selected':'' }}>IDR (Rp)</option>
        <option value="USD" {{ $reqCcy=='USD'?'selected':'' }}>USD ($)</option>
        <option value="EUR" {{ $reqCcy=='EUR'?'selected':'' }}>EUR (€)</option>
      </select>
    </div>

    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Apply</button>
      <a class="btn btn-secondary" href="{{ route('financials.index') }}">Reset Filters</a>
    </div>
  </form>

  @php
    // dari controller: $rate & $symbol
    $fmt = fn($n)=> number_format($n,0,',','.');
  @endphp

  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
      <thead class="table-primary">
        <tr>
          <th style="min-width:140px">Company</th>
          <th>Year</th>
          <th>Revenue</th>
          <th class="col-hide-md">EBITDA</th>
          <th class="col-hide-md">Net Profit</th>
          <th class="col-hide-md">EBITDA Margin</th>
          <th class="col-hide-md">Net Profit Margin</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($financials as $f)
        @php
          $rev = $f->revenue_idr / $rate;
          $ebt = $f->ebitda_idr  / $rate;
          $np  = $f->net_profit_idr / $rate;
        @endphp
        <tr>
          <td class="fw-semibold">
            <div class="text-truncate" style="max-width:180px">{{ $f->company }}</div>
            <div class="d-md-none small text-muted">
              Rev: {{ $symbol }} {{ $fmt($rev) }},
              EBD: {{ $symbol }} {{ $fmt($ebt) }},
              NP: {{ $symbol }} {{ $fmt($np) }}
            </div>
          </td>
          <td>{{ $f->year }}</td>
          <td>{{ $symbol }} {{ $fmt($rev) }}</td>
          <td class="col-hide-md">{{ $symbol }} {{ $fmt($ebt) }}</td>
          <td class="col-hide-md">{{ $symbol }} {{ $fmt($np) }}</td>
          <td class="col-hide-md">{{ number_format($f->ebitda_margin_pct,2) }}%</td>
          <td class="col-hide-md">{{ number_format($f->net_profit_margin_pct,2) }}%</td>
          <td class="text-nowrap">
            <a class="btn btn-success btn-sm" href="{{ route('financials.edit',$f) }}">Edit</a>
            <form action="{{ route('financials.destroy',$f) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Delete</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-2">{{ $financials->links() }}</div>
</div>
@endsection
