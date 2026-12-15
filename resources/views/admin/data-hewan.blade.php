@extends('layout.admin')

@section('title', 'Data Hewan')
@section('subtitle', 'Daftar hewan yang tersedia di Adopaw')

@section('content')
  @include('admin._alert')

  <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <form action="{{ route('admin.hewan.index') }}" method="GET" class="d-flex gap-2">
      <input type="text" name="search" class="form-control" placeholder="Cari nama hewan / ras..." value="{{ $search }}">
      <button type="submit" class="btn" style="background-color: #263A73; color: white; border-radius: 0.5rem;;">Cari</button>
      @if ($search)
        <a href="{{ route('admin.hewan.index') }}" class="btn" style="background-color: #313131; color: white; border-radius: 0.5rem;;">Reset</a>
      @endif
    </form>

    <a href="{{ route('admin.hewan.create') }}" class="btn" style="background-color: #136d56; color: white; border-radius: 0.5rem;;">+ Tambah Hewan</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead style="--bs-table-bg: #09173e; --bs-table-color: white;">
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
                <span class="badge" style="background-color: #136d56; color: white;">Tersedia</span>
              @elseif ($item->status_adopsi === 'Proses Adopsi')
                <span class="badge" style="background-color: #dea916; color: white;">Proses Adopsi</span>
              @else
                <span class="badge" style="background-color: #dc3545; color: white;">Sudah Diadopsi</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.hewan.show', $item) }}" class="btn" style="background-color: #263A73; color: white; border-radius: 0.5rem;;">Detail</a>
              <a href="{{ route('admin.hewan.edit', $item) }}" class="btn" style="background-color: #FF6B35; color: white; border-radius: 0.5rem;;">Edit</a>
              <form action="{{ route('admin.hewan.destroy', $item) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus data hewan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn" style="background-color: #E84855; color: white; border-radius: 0.5rem;;">Hapus</button>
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
