@extends('layout.user')

@section('title', 'Home - Adopaw')

@section('content')
  <div class="p-4 mb-4 bg-white border rounded">
    <h1>Selamat Datang di Adopaw</h1>
    <p class="text-muted">Website adopsi hewan peliharaan. Pilih hewan yang tersedia dan langsung isi formulir pengajuan adopsi.</p>

    <form action="{{ route('user.katalog-hewan') }}" method="GET" class="d-flex gap-2" style="max-width: 450px;">
      <input type="text" name="search" class="form-control" placeholder="Cari nama hewan atau ras...">
      <button type="submit" class="btn btn-primary">Cari</button>
    </form>
  </div>

  <h4 class="mb-3">Daftar Hewan Adopaw</h4>
  <div class="row g-3">
    @forelse ($hewan as $item)
      <div class="col-md-4">
        <div class="card h-100">
          <img src="{{ $item->foto_url }}" class="card-img-top" alt="{{ $item->nama_hewan }}" height="200" style="object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title">{{ $item->nama_hewan }}</h5>
            <p class="card-text small text-muted mb-2">
              {{ $item->kategori->nama_kategori }} | {{ $item->ras }} | {{ $item->umur }}
            </p>
            <p class="card-text small mb-2">{{ Str::limit($item->deskripsi, 80) }}</p>

            @if ($item->status_adopsi === 'Tersedia')
              <span class="badge bg-success">Tersedia</span>
            @elseif ($item->status_adopsi === 'Proses Adopsi')
              <span class="badge bg-warning text-dark">Proses Adopsi</span>
            @else
              <span class="badge bg-danger">Sudah Diadopsi</span>
            @endif
          </div>
          <div class="card-footer bg-white d-flex gap-2">
            <a href="{{ route('user.hewan.detail', $item) }}" class="btn btn-outline-secondary btn-sm flex-fill">Detail</a>
            @if ($item->status_adopsi === 'Tersedia')
              <a href="{{ route('user.adopsi.create', $item) }}" class="btn btn-primary btn-sm flex-fill">Ajukan Adopsi</a>
            @else
              <button class="btn btn-secondary btn-sm flex-fill" disabled>{{ $item->status_adopsi }}</button>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <p class="text-muted">Belum ada data hewan.</p>
      </div>
    @endforelse
  </div>

  <!-- Pagination maksimal 5 hewan per halaman -->
  <div class="mt-4">
    {{ $hewan->links() }}
  </div>
@endsection
