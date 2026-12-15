@extends('layout.admin')

@section('title', 'Daftar Pengajuan Adopsi')
@section('subtitle', 'Daftar pengajuan adopsi yang dikirim oleh pengunjung')

@section('content')
  @include('admin._alert')

  <form action="{{ route('admin.adopsi.index') }}" method="GET" class="d-flex gap-2 mb-3" style="max-width: 400px;">
    <input type="text" name="search" class="form-control" placeholder="Cari nama pengaju / no HP..." value="{{ $search }}">
    <button type="submit" class="btn" style="background-color: #263A73; color: white;">Cari</button>
    @if ($search)
      <a href="{{ route('admin.adopsi.index') }}" class="btn btn-secondary">Reset</a>
    @endif
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead style="--bs-table-bg: #09173e; --bs-table-color: white;">
        <tr>
          <th>No</th>
          <th>Nama Pengaju</th>
          <th>No HP</th>
          <th>Alamat</th>
          <th>Hewan</th>
          <th>Jenis</th>
          <th>Ras</th>
          <th>Alasan Adopsi</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($adopsi as $item)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_pengaju }}</td>
            <td>{{ $item->no_hp }}</td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->hewan->nama_hewan ?? '-' }}</td>
            <td>{{ $item->hewan->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $item->hewan->ras ?? '-' }}</td>
            <td>{{ $item->alasan_adopsi }}</td>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
            <td><span class="badge bg-secondary">{{ $item->status }}</span></td>
            <td>
              <a href="{{ route('admin.adopsi.edit', $item) }}"
                  class="btn btn-warning btn-sm">
                    Edit
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="10" class="text-center">Belum ada pengajuan adopsi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
