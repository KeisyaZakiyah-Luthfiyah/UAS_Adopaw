@extends('layout.admin')

@section('title', 'Ubah Hewan')
@section('subtitle', 'Perbarui data hewan yang dipilih')

@section('content')
  <form action="{{ route('admin.hewan.update', $hewan) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.hewan._form')
    <button type="submit" class="btn" style="background-color: #263A73; color: white;">Simpan Perubahan</button>
    <a href="{{ route('admin.hewan.index') }}" class="btn btn-secondary">Batal</a>
  </form>
@endsection
