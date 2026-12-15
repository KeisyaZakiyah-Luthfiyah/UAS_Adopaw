@extends('layout.user')

@section('title', 'Riwayat Pengajuan Adopsi - Adopaw')

@section('content')
  <h3 class="mb-3">Riwayat Pengajuan Adopsi Saya</h3>

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Hewan</th>
              <th>Jenis</th>
              <th>Ras</th>
              <th>Nama Pengaju</th>
              <th>No HP</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($adopsi as $item)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->hewan->nama_hewan ?? '-' }}</td>
                <td>{{ $item->hewan->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $item->hewan->ras ?? '-' }}</td>
                <td>{{ $item->nama_pengaju }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                <td><span class="badge bg-secondary">{{ $item->status }}</span></td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center">Belum ada riwayat pengajuan adopsi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
