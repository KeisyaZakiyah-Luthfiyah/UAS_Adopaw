@extends('layout.user')

@section('title', 'Katalog Hewan - Adopaw')

@section('content')
  <h3 class="mb-3">Katalog Hewan</h3>

  <!-- Pencarian saja (tanpa filter kategori) -->
  <form action="{{ route('user.katalog-hewan') }}" method="GET"
        class="d-flex gap-2 mb-4" style="max-width: 500px;">

      <input
          type="text"
          name="search"
          class="form-control"
          placeholder="Cari nama, ras, kategori, umur, atau status..."
          value="{{ $search }}"
      >

      <button type="submit" class="btn" style="background-color: #263A73; color: white;">Cari</button>

      @if ($search)
          <a href="{{ route('user.katalog-hewan') }}"
            class="btn btn-secondary">Reset</a>
      @endif
  </form>


  <div class="row g-3">
    @forelse ($hewan as $item)
      <div class="col-md-4">
        <div class="card h-100" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);">
          <img src="{{ $item->foto_url }}" class="card-img-top" alt="{{ $item->nama_hewan }}" height="200" style="object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title">{{ $item->nama_hewan }}</h5>
            <p class="small text-muted mb-1">
              {{ $item->kategori->nama_kategori }} | Ras: {{ $item->ras }}
            </p>
            <p class="small text-muted mb-2">
              Umur: {{ $item->umur }} | {{ $item->jenis_kelamin }} | {{ $item->status_vaksin }}
            </p>
            @if ($item->status_adopsi === 'Tersedia')
              <span class="badge" style="background-color: #136d56; color: white;">Tersedia</span>
            @elseif ($item->status_adopsi === 'Proses Adopsi')
              <span class="badge" style="background-color: #ffc107; color: black;">Proses Adopsi</span>
            @else
              <span class="badge" style="background-color: #dc3545; color: white;">Sudah Diadopsi</span>
            @endif
          </div>
          <div class="card-footer bg-white d-flex gap-2">
            <a href="{{ route('user.hewan.detail', $item) }}" class="btn btn-sm flex-fill" style="background-color: #263A73; color: white; border-radius: 8px;">Detail</a>
            @if ($item->status_adopsi === 'Tersedia')
              <a href="{{ route('user.adopsi.create', $item) }}" class="btn btn-sm flex-fill" style="background-color: #136d56; color: white; border-radius: 8px;">Ajukan Adopsi</a>
            @else
              <button class="btn btn-secondary btn-sm flex-fill" disabled>{{ $item->status_adopsi }}</button>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <p class="text-muted">Tidak ada hewan yang ditemukan.</p>
      </div>
    @endforelse
  </div>

  <!-- Pagination maksimal 5 hewan per halaman -->
  <div class="mt-4">
    {{ $hewan->links() }}
  </div>
@endsection
