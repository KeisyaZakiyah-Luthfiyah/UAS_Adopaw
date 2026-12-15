@extends('layout.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan data hewan dan pengajuan adopsi')

@section('content')
  <div class="row g-3">
    <div class="col">
      <div class="card" style="background-color: #263A73; color: white;">
        <div class="card-body">
          <h6>Total Hewan</h6>
          <h3>{{ $totalHewan }}</h3>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card" style="background-color: #09173e; color: white;">
        <div class="card-body">
          <h6>Tersedia</h6>
          <h3>{{ $hewanTersedia }}</h3>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card" style="background-color: #263A73; color: white;">
        <div class="card-body">
          <h6>Total Pengajuan</h6>
          <h3>{{ $totalPengajuan }}</h3>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card" style="background-color: #09173e; color: white;">
        <div class="card-body">
          <h6>Sudah Diadopsi</h6>
          <h3>{{ $sudahDiadopsi }}</h3>
        </div>
      </div>
    </div>
  </div>

<div class="mt-4">
    <h3 style="color: #263A73;">
        Hello, Admin Paw! 🐾
    </h3>

    <p>
        Selamat datang di Adopaw Dashboard.
        Setiap hewan berhak mendapatkan rumah yang penuh kasih.
        Yuk, kelola data hewan dan pantau pengajuan adopsi
        untuk membantu mereka menemukan keluarga terbaiknya.
    </p>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.hewan.index') }}"
           class="btn text-white"
           style="background-color: #263A73;">
            Data Hewan →
        </a>

        <a href="{{ route('admin.adopsi.index') }}"
           class="btn text-white"
           style="background-color: #09173e;">
            Pengajuan Adopsi →
        </a>
    </div>
</div>
@endsection
