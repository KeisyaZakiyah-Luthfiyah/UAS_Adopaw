<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label for="nama_hewan" class="form-label">Nama Hewan</label>
    <input type="text" id="nama_hewan" name="nama_hewan" value="{{ old('nama_hewan', $hewan->nama_hewan) }}"
           class="form-control @error('nama_hewan') is-invalid @enderror">
    @error('nama_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label for="kategori_id" class="form-label">Jenis Hewan</label>
    <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
      <option value="">-- Pilih Jenis Hewan --</option>
      @foreach ($kategori as $item)
        <option value="{{ $item->id }}" @selected(old('kategori_id', $hewan->kategori_id) == $item->id)>
          {{ $item->nama_kategori }}
        </option>
      @endforeach
    </select>
    @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label for="ras" class="form-label">Ras</label>
    <input type="text" id="ras" name="ras" value="{{ old('ras', $hewan->ras) }}"
           class="form-control @error('ras') is-invalid @enderror">
    @error('ras')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label for="umur" class="form-label">Umur</label>
    <input type="text" id="umur" name="umur" value="{{ old('umur', $hewan->umur) }}"
           class="form-control @error('umur') is-invalid @enderror" placeholder="Contoh: 8 Bulan">
    @error('umur')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
      <option value="Jantan" @selected(old('jenis_kelamin', $hewan->jenis_kelamin) === 'Jantan')>Jantan</option>
      <option value="Betina" @selected(old('jenis_kelamin', $hewan->jenis_kelamin) === 'Betina')>Betina</option>
    </select>
  </div>

  <div class="col-md-4">
    <label for="status_vaksin" class="form-label">Status Vaksin</label>
    <select id="status_vaksin" name="status_vaksin" class="form-select">
      <option value="Sudah Vaksin" @selected(old('status_vaksin', $hewan->status_vaksin) === 'Sudah Vaksin')>Sudah Vaksin</option>
      <option value="Belum Vaksin" @selected(old('status_vaksin', $hewan->status_vaksin) === 'Belum Vaksin')>Belum Vaksin</option>
    </select>
  </div>

  <div class="col-md-4">
    <label for="status_adopsi" class="form-label">Status Adopsi</label>
    <select id="status_adopsi" name="status_adopsi" class="form-select">
      @foreach (['Tersedia', 'Proses Adopsi', 'Sudah Diadopsi'] as $st)
        <option value="{{ $st }}" @selected(old('status_adopsi', $hewan->status_adopsi ?? 'Tersedia') === $st)>{{ $st }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-12">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $hewan->deskripsi) }}</textarea>
  </div>

  <div class="col-md-6">
    <label for="foto" class="form-label">Upload Foto Hewan</label>
    <input type="file" id="foto" name="foto" accept="image/*"
           class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto(event)">
    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label d-block">Preview Foto</label>
    <img id="foto-preview" src="{{ $hewan->exists ? $hewan->foto_url : 'https://placehold.co/250x160?text=Preview' }}"
         width="200" height="130" style="object-fit: cover;" class="border">
  </div>
</div>

@push('scripts')
<script>
  function previewFoto(event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('foto-preview').src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  }
</script>
@endpush
