
@extends('layout.admin')

@section('title', 'Edit Pengajuan Adopsi')
@section('subtitle', 'Perbarui status pengajuan adopsi')

@section('content')
  @include('admin._alert')

  <div class="card">
    <div class="card-body">

      <h5 class="mb-3">Informasi Pengajuan</h5>

      <div class="mb-3">
        <label class="form-label">Nama Pengaju</label>
        <input type="text" class="form-control"
               value="{{ $adopsi->nama_pengaju }}" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label">Nomor HP</label>
        <input type="text" class="form-control"
               value="{{ $adopsi->no_hp }}" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea class="form-control" rows="2" readonly>{{ $adopsi->alamat }}</textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Hewan</label>
        <input type="text" class="form-control"
               value="{{ $adopsi->hewan->nama_hewan ?? '-' }}" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label">Alasan Adopsi</label>
        <textarea class="form-control" rows="3" readonly>{{ $adopsi->alasan_adopsi }}</textarea>
      </div>

      <hr>

      <form action="{{ route('admin.adopsi.update', $adopsi) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="status" class="form-label">Status Pengajuan</label>

          <select name="status" id="status" class="form-select">
            @foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $st)
              <option value="{{ $st }}"
                @selected(old('status', $adopsi->status) === $st)>
                {{ $st }}
              </option>
            @endforeach
          </select>

          @error('status')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <button type="submit" class="btn" style="background-color: #263A73; color: white;">
          Simpan Perubahan
        </button>

        <a href="{{ route('admin.adopsi.index') }}"
           class="btn btn-secondary">
          Batal
        </a>
      </form>

    </div>
  </div>
@endsection
