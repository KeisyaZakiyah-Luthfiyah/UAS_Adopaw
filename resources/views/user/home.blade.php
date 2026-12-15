@extends('layout.user')

@section('title', 'Home - Adopaw')

@section('content')
  <!-- Banner Sambutan -->
  <div class="rounded-4 overflow-hidden mb-3"
      style="
          min-height: 350px;
          background-image: url('{{ asset('img/banner.png') }}');
          background-size: cover;
          background-position: center;
          display: flex;
          align-items: center;
          justify-content: center;
          text-align: center;
      ">

      <div class="text-white p-4">
          <h1 class="fw-bold">Selamat Datang di Adopaw!</h1>
          <p class="mb-0">
              Website Adopsi Hewan Peliharaan
          </p>
      </div>
  </div>

  <!-- Search Bar -->
  <form action="{{ route('user.katalog-hewan') }}"
        method="GET"
        class="d-flex gap-2 mb-4"
        style="max-width: 500px;">

      <input type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama hewan/ras/jenis...">

      <button type="submit"
              class="btn text-white"
              style="background-color: #263A73;">
          Cari
      </button>
  </form>

  <h4 class="mb-3">Daftar Hewan Adopaw</h4>
  <div class="row g-3">
    @forelse ($hewan as $item)
      <div class="col-md-4">
        <div class="card h-100" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);">
          <img src="{{ $item->foto_url }}" class="card-img-top" alt="{{ $item->nama_hewan }}" height="200" style="object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title">{{ $item->nama_hewan }}</h5>
            <p class="card-text small text-muted mb-2">
              {{ $item->kategori->nama_kategori }} | {{ $item->ras }} | {{ $item->umur }}
            </p>
            <p class="card-text small mb-2">{{ Str::limit($item->deskripsi, 80) }}</p>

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
              <button class="btn btn-sm flex-fill" style="background-color: #6c757d; color: white; border-radius: 8px;" disabled>{{ $item->status_adopsi }}</button>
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
