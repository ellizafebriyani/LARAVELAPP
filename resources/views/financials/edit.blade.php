@extends('layout')

@section('content')
<div class="box">
  <h4 class="fw-bold mb-3">Edit Financial Data</h4>

  <form method="POST" action="{{ route('financials.update',$financial) }}" class="row g-3">
    @csrf @method('PUT')
    <div class="col-12 col-md-6">
      <label class="form-label">Company</label>
      <input name="company" class="form-control" value="{{ old('company',$financial->company) }}" required>
    </div>
    <div class="col-6 col-md-2">
      <label class="form-label">Year</label>
      <input name="year" type="number" class="form-control" value="{{ old('year',$financial->year) }}" required>
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">Revenue (Rp)</label>
      <input name="revenue_idr" type="number" class="form-control" value="{{ old('revenue_idr',$financial->revenue_idr) }}" required>
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">EBITDA (Rp)</label>
      <input name="ebitda_idr" type="number" class="form-control" value="{{ old('ebitda_idr',$financial->ebitda_idr) }}" required>
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">Net Profit (Rp)</label>
      <input name="net_profit_idr" type="number" class="form-control" value="{{ old('net_profit_idr',$financial->net_profit_idr) }}" required>
    </div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Update</button>
      <a href="{{ route('financials.index') }}" class="btn btn-secondary">Back</a>
    </div>
  </form>

  <small class="text-muted d-block mt-2">* Margin dihitung otomatis saat disimpan.</small>
</div>
@endsection
