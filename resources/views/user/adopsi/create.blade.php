@extends('layout.user')

@section('title', 'Formulir Pengajuan Adopsi - Adopaw')

@section('content')
  <h3 class="mb-3">Formulir Pengajuan Adopsi</h3>

  <div class="row g-4">
    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('user.adopsi.store', $hewan) }}" method="POST"
                onsubmit="return confirm('Kirim pengajuan adopsi untuk {{ $hewan->nama_hewan }}?')">
            @csrf

            <div class="mb-3">
              <label for="nama_pengaju" class="form-label">Nama Lengkap</label>
              <input type="text" id="nama_pengaju" name="nama_pengaju"
                     value="{{ old('nama_pengaju') }}"
                     placeholder="Masukkan nama lengkapmu"
                     class="form-control @error('nama_pengaju') is-invalid @enderror">
              @error('nama_pengaju')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
              <input type="text" id="no_hp" name="no_hp"
                     value="{{ old('no_hp') }}"
                     placeholder="Masukkan nomor HP"
                     class="form-control @error('no_hp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
              @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat Lengkap</label>
              <textarea id="alamat" name="alamat" rows="2"
                        class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat lengkapmu">{{ old('alamat') }}</textarea>
              @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label for="alasan_adopsi" class="form-label">Alasan Mengadopsi</label>
              <textarea id="alasan_adopsi" name="alasan_adopsi" rows="3"
                        class="form-control @error('alasan_adopsi') is-invalid @enderror"
                        placeholder="Tuliskan alasan dan kesiapan Anda merawat hewan ini">{{ old('alasan_adopsi') }}</textarea>
              @error('alasan_adopsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn" style="background-color: #136d56; color: white;">Kirim Pengajuan Adopsi</button>
            <a href="{{ route('user.katalog-hewan') }}" class="btn btn-secondary">Batal</a>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card">
        <div class="card-header fw-bold">Hewan yang Akan Diadopsi</div>
        <img src="{{ $hewan->foto_url }}" alt="{{ $hewan->nama_hewan }}" class="card-img-top" height="220" style="object-fit: cover;">
        <div class="card-body">
          <h5>{{ $hewan->nama_hewan }}</h5>
          <p class="mb-1">Jenis: {{ $hewan->kategori->nama_kategori }}</p>
          <p class="mb-1">Ras: {{ $hewan->ras }}</p>
          <p class="mb-0">Umur: {{ $hewan->umur }} ({{ $hewan->jenis_kelamin }})</p>
        </div>
      </div>
    </div>
  </div>
@endsection
