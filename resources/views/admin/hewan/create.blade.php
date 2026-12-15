@extends('layout.admin')

@section('title', 'Tambah Hewan')
@section('subtitle', 'Isi formulir berikut untuk menambah data hewan baru')

@section('content')
  <form action="{{ route('admin.hewan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.hewan._form')
    <button type="submit" class="btn" style="background-color: #263A73; color: white;">Simpan</button>
    <a href="{{ route('admin.hewan.index') }}" class="btn btn-secondary">Batal</a>
  </form>
@endsection
