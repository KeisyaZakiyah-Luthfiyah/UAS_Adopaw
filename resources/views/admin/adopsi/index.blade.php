@extends('layout.admin')

@section('title', 'Daftar Pengajuan Adopsi')
@section('subtitle', 'Daftar pengajuan adopsi yang dikirim oleh pengunjung')

@section('content')
  @include('admin._alert')

  <form action="{{ route('admin.adopsi.index') }}" method="GET" class="d-flex gap-2 mb-3" style="max-width: 400px;">
    <input type="text" name="search" class="form-control" placeholder="Cari nama pengaju / no HP..." value="{{ $search }}">
    <button type="submit" class="btn btn-primary">Cari</button>
    @if ($search)
      <a href="{{ route('admin.adopsi.index') }}" class="btn btn-secondary">Reset</a>
    @endif
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama Pengaju</th>
          <th>No HP & Alamat</th>
          <th>Hewan</th>
          <th>Alasan Adopsi</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Ubah Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($adopsi as $item)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_pengaju }}</td>
            <td>
              <div>{{ $item->no_hp }}</div>
              <small class="text-muted">{{ $item->alamat }}</small>
            </td>
            <td>{{ $item->hewan->nama_hewan ?? '-' }} ({{ $item->hewan->kategori->nama_kategori ?? '-' }})</td>
            <td>{{ $item->alasan_adopsi }}</td>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
            <td><span class="badge bg-secondary">{{ $item->status }}</span></td>
            <td>
              <form action="{{ route('admin.adopsi.updateStatus', $item) }}" method="POST" class="d-flex gap-1">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select form-select-sm">
                  @foreach (['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected($item->status === $st)>{{ $st }}</option>
                  @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center">Belum ada pengajuan adopsi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
