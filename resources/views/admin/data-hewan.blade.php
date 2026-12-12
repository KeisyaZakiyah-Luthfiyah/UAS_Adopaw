@extends('layout.admin')

@section('title', 'Data Hewan')
@section('subtitle', 'Daftar hewan yang tersedia di Adopaw')

@section('content')
  @include('admin._alert')

  <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <form action="{{ route('admin.hewan.index') }}" method="GET" class="d-flex gap-2">
      <input type="text" name="search" class="form-control" placeholder="Cari nama hewan / ras..." value="{{ $search }}">
      <button type="submit" class="btn btn-primary">Cari</button>
      @if ($search)
        <a href="{{ route('admin.hewan.index') }}" class="btn btn-secondary">Reset</a>
      @endif
    </form>

    <a href="{{ route('admin.hewan.create') }}" class="btn btn-success">+ Tambah Hewan</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Nama Hewan</th>
          <th>Jenis</th>
          <th>Ras</th>
          <th>Umur</th>
          <th>Stok</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($hewan as $item)
          <tr>
            <td>{{ $hewan->firstItem() + $loop->index }}</td>
            <td>
              <img src="{{ $item->foto_url }}" alt="{{ $item->nama_hewan }}" width="60" height="45" style="object-fit: cover;">
            </td>
            <td>{{ $item->nama_hewan }}</td>
            <td>{{ $item->kategori->nama_kategori }}</td>
            <td>{{ $item->ras }}</td>
            <td>{{ $item->umur }}</td>
            <td>{{ $item->stok }}</td>
            <td>
              @if ($item->status_adopsi === 'Tersedia')
                <span class="badge bg-success">Tersedia</span>
              @elseif ($item->status_adopsi === 'Proses Adopsi')
                <span class="badge bg-warning text-dark">Proses Adopsi</span>
              @else
                <span class="badge bg-danger">Sudah Diadopsi</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.hewan.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
              <a href="{{ route('admin.hewan.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('admin.hewan.destroy', $item) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus data hewan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center">Belum ada data hewan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="mt-3">
    {{ $hewan->links() }}
  </div>
@endsection
