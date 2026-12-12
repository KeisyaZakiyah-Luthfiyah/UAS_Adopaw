@extends(Auth::user()->isAdmin() ? 'layout.admin' : 'layout.user')

@section('title', 'Profil Saya')
@section('subtitle', 'Perbarui informasi akun dan password Anda')

@section('content')
  @if (session('success') && Auth::user()->isAdmin())
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card mb-4">
    <div class="card-header fw-bold">Perbarui Data Profil ({{ $user->role }})</div>
    <div class="card-body">
      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
          <label for="name" class="form-label">Nama</label>
          <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                 class="form-control @error('name') is-invalid @enderror">
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                 class="form-control @error('email') is-invalid @enderror">
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="no_hp" class="form-label">No HP</label>
          <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $user->no_hp) }}" class="form-control">
        </div>

        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <textarea id="alamat" name="alamat" rows="2" class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Profil</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header fw-bold">Ubah Password</div>
    <div class="card-body">
      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="current_password" class="form-label">Password Lama</label>
          <input id="current_password" name="current_password" type="password" class="form-control">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password Baru</label>
          <input id="password" name="password" type="password" class="form-control">
        </div>
        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
          <input id="password_confirmation" name="password_confirmation" type="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-dark">Ubah Password</button>
      </form>
    </div>
  </div>
@endsection
