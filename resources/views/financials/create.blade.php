@extends('layout')

@section('content')
<div class="box">
  <h4 class="fw-bold mb-3">Add Financial Data</h4>

  <form method="POST" action="{{ route('financials.store') }}" class="row g-3">
    @csrf
    <div class="col-12 col-md-6">
      <label class="form-label">Company Name *</label>
      <input name="company" class="form-control" placeholder="e.g., PT Garuda Energi Tbk" required>
    </div>
    <div class="col-6 col-md-2">
      <label class="form-label">Year *</label>
      <input name="year" type="number" class="form-control" value="{{ date('Y') }}" required>
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">Revenue (Rp) *</label>
      <input name="revenue_idr" type="number" class="form-control" inputmode="numeric" required>
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">EBITDA (Rp) *</label>
      <input name="ebitda_idr" type="number" class="form-control" inputmode="numeric" required>
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">Net Profit (Rp) *</label>
      <input name="net_profit_idr" type="number" class="form-control" inputmode="numeric" required>
    </div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Save Data</button>
      <a href="{{ route('financials.index') }}" class="btn btn-secondary">Back</a>
    </div>
  </form>

  <small class="text-muted d-block mt-2">* Margin dihitung otomatis saat disimpan.</small>
</div>
@endsection
