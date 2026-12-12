@extends('layout.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan data hewan dan pengajuan adopsi')

@section('content')
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card text-bg-primary">
        <div class="card-body">
          <h6>Total Hewan</h6>
          <h3>{{ $totalHewan }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-success">
        <div class="card-body">
          <h6>Tersedia</h6>
          <h3>{{ $hewanTersedia }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-warning">
        <div class="card-body">
          <h6>Proses Adopsi</h6>
          <h3>{{ $prosesAdopsi }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-danger">
        <div class="card-body">
          <h6>Sudah Diadopsi</h6>
          <h3>{{ $sudahDiadopsi }}</h3>
        </div>
      </div>
    </div>
  </div>
@endsection
