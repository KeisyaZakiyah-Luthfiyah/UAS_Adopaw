@extends('layout.admin')

@section('title', 'Detail Hewan')
@section('subtitle', 'Informasi lengkap data hewan')

@section('content')
  <div class="row">
    <div class="col-md-4 mb-3">
      <img src="{{ $hewan->foto_url }}" alt="{{ $hewan->nama_hewan }}" class="img-fluid border">
    </div>
    <div class="col-md-8">
      <table class="table table-bordered">
        <tr><th width="180">Nama Hewan</th><td>{{ $hewan->nama_hewan }}</td></tr>
        <tr><th>Jenis Hewan</th><td>{{ $hewan->kategori->nama_kategori }}</td></tr>
        <tr><th>Ras</th><td>{{ $hewan->ras }}</td></tr>
        <tr><th>Umur</th><td>{{ $hewan->umur }}</td></tr>
        <tr><th>Jenis Kelamin</th><td>{{ $hewan->jenis_kelamin }}</td></tr>
        <tr><th>Status Vaksin</th><td>{{ $hewan->status_vaksin }}</td></tr>
        <tr><th>Stok</th><td>{{ $hewan->stok }}</td></tr>
        <tr><th>Status Adopsi</th><td>{{ $hewan->status_adopsi }}</td></tr>
        <tr><th>Deskripsi</th><td>{{ $hewan->deskripsi ?: '-' }}</td></tr>
      </table>
      <a href="{{ route('admin.hewan.edit', $hewan) }}" class="btn btn-warning">Edit</a>
      <a href="{{ route('admin.hewan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
@endsection
