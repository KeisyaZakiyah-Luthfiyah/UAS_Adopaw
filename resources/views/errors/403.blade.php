@extends('layout.user')

@section('title', 'Akses Ditolak - Adopaw')

@section('content')
  <div class="text-center py-5">
    <h1 class="display-3 text-danger fw-bold">403</h1>
    <h4>Akses Ditolak</h4>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin.' }}</p>
    <a href="{{ route('user.beranda') }}" class="btn btn-primary">Kembali ke Home</a>
  </div>
@endsection
