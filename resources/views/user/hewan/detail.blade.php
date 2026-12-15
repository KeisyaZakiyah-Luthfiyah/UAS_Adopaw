@extends('layout.user')

@section('title', $hewan->nama_hewan . ' - Adopaw')

@section('content')
  <a href="{{ route('user.katalog-hewan') }}" class="btn btn-secondary btn-sm mb-3">&laquo; Kembali ke Katalog</a>

  <div class="card">
    <div class="card-body row g-4">
      <div class="col-md-5">
        <img src="{{ $hewan->foto_url }}" alt="{{ $hewan->nama_hewan }}" class="img-fluid border w-100">
      </div>
      <div class="col-md-7">
        <h3>{{ $hewan->nama_hewan }}</h3>
        <table class="table table-bordered mt-3">
          <tr><th width="160">Jenis</th><td>{{ $hewan->kategori->nama_kategori }}</td></tr>
          <tr><th>Ras</th><td>{{ $hewan->ras }}</td></tr>
          <tr><th>Umur</th><td>{{ $hewan->umur }}</td></tr>
          <tr><th>Jenis Kelamin</th><td>{{ $hewan->jenis_kelamin }}</td></tr>
          <tr><th>Status Vaksin</th><td>{{ $hewan->status_vaksin }}</td></tr>
          <tr>
            <th>Status</th>
            <td>
              @if ($hewan->status_adopsi === 'Tersedia')
                <span class="badge bg-success">Tersedia</span>
              @elseif ($hewan->status_adopsi === 'Proses Adopsi')
                <span class="badge bg-warning text-dark">Proses Adopsi</span>
              @else
                <span class="badge bg-danger">Sudah Diadopsi</span>
              @endif
            </td>
          </tr>
          <tr><th>Deskripsi</th><td>{{ $hewan->deskripsi ?: '-' }}</td></tr>
        </table>

        @if ($hewan->status_adopsi === 'Tersedia')
          <a href="{{ route('user.adopsi.create', $hewan) }}" class="btn" style="background-color: #136d56; color: white;">
            Ajukan Adopsi Sekarang
          </a>
        @else
          <button class="btn btn-secondary" disabled>{{ $hewan->status_adopsi }}</button>
        @endif
      </div>
    </div>
  </div>
@endsection
