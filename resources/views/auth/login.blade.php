@extends('layouts.app')
@section('content')
@php $setting = $setting ?? \App\Models\PengaturanSitus::getSetting(); @endphp

<div style="min-height:100vh;background:var(--light);display:flex;align-items:center;padding:100px 0 60px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="auth-card wow fadeInUp">

          {{-- Logo --}}
          <div class="auth-logo">
            <div class="dot"><i class="fa fa-heart"></i></div>
            <h2 class="fw-bold mb-1" style="font-family:'Cormorant Garamond',serif;font-size:1.7rem;">
              <span class="logo-albaari">{{ explode(' ', $setting->nama_organisasi)[0] }}</span><span
                class="logo-foundation"> {{ implode(' ', array_slice(explode(' ', $setting->nama_organisasi), 1)) ?: 'Foundation' }}</span>
            </h2>
            <p style="font-size:13.5px;color:var(--text-muted);">Masuk ke akun donatur Anda</p>
          </div>

          @if(session('error'))
          <div class="alert alert-danger mb-4"><i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
          @endif

          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
              <label>Email <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);">
                  <i class="fa fa-envelope" style="font-size:13px;"></i>
                </span>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="email@contoh.com" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between mb-1">
                <label class="mb-0">Password <span class="text-danger">*</span></label>
              </div>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);">
                  <i class="fa fa-lock" style="font-size:13px;"></i>
                </span>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required>
                <button type="button" class="input-group-text" style="border-color:var(--border);background:var(--white);cursor:pointer;"
                        onclick="togglePwd()">
                  <i class="fa fa-eye-slash" id="pwd-icon" style="font-size:12px;color:var(--text-muted);"></i>
                </button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:13.5px;">Ingat saya</label>
              </div>
              <a href="{{ route('password.forgot') }}" style="font-size:13.5px;color:var(--primary);font-weight:600;">
                Lupa Password?
              </a>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
              <i class="fa fa-sign-in-alt me-2"></i>Masuk
            </button>
          </form>

          <div class="text-center pt-3" style="border-top:1px solid var(--border);">
            <p style="font-size:13.5px;color:var(--text-muted);" class="mb-0">
              Belum punya akun?
              <a href="{{ route('register') }}" class="fw-bold" style="color:var(--primary);">Daftar Sekarang →</a>
            </p>
          </div>

          <div class="text-center mt-3">
            <a href="{{ url('/') }}" style="font-size:12.5px;color:var(--text-muted);">
              <i class="fa fa-arrow-left me-1"></i>Kembali ke Beranda
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
function togglePwd() {
  const input = document.getElementById('password');
  const icon  = document.getElementById('pwd-icon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  } else {
    input.type = 'password';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  }
}
</script>
@endsection
