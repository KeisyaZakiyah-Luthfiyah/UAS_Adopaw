@extends('layout.user')

@section('title', 'Register - Adopaw')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card">
        <div class="card-header fw-bold">Register Akun Adopaw</div>
        <div class="card-body">
          <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Nama Lengkap</label>
              <input id="name" type="text" name="name" value="{{ old('name') }}" required
                     class="form-control @error('name') is-invalid @enderror">
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" type="email" name="email" value="{{ old('email') }}" required
                     class="form-control @error('email') is-invalid @enderror">
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input id="password" type="password" name="password" required
                     class="form-control @error('password') is-invalid @enderror">
              @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
              <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
            <p class="text-center small mt-3 mb-0">
              Sudah punya akun? <a href="{{ route('login') }}">Login</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
