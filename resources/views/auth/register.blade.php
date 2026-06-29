@extends('layouts.app')
@section('content')
@php $setting = $setting ?? \App\Models\PengaturanSitus::getSetting(); @endphp

<div style="min-height:100vh;background:var(--light);display:flex;align-items:center;padding:100px 0 60px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="auth-card wow fadeInUp">

          {{-- Logo --}}
          <div class="auth-logo">
            <div class="dot"><i class="fa fa-user-plus"></i></div>
            <h2 class="fw-bold mb-1" style="font-family:'Cormorant Garamond',serif;font-size:1.7rem;">
              <span class="logo-albaari">{{ explode(' ', $setting->nama_organisasi)[0] }}</span><span
                class="logo-foundation"> {{ implode(' ', array_slice(explode(' ', $setting->nama_organisasi), 1)) ?: 'Foundation' }}</span>
            </h2>
            <p style="font-size:13.5px;color:var(--text-muted);">Buat akun donatur baru</p>
          </div>

          @if($errors->any())
          <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $e)<div><i class="fa fa-circle me-1" style="font-size:8px;"></i>{{ $e }}</div>@endforeach
          </div>
          @endif

          <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="row g-3">
              <div class="col-12">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);"><i class="fa fa-user" style="font-size:12px;"></i></span>
                  <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                         value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
                  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>

              <div class="col-12">
                <label>Email <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);"><i class="fa fa-envelope" style="font-size:12px;"></i></span>
                  <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                         value="{{ old('email') }}" placeholder="email@contoh.com" required>
                  @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>

              <div class="col-12">
                <label>No HP / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);"><i class="fa fa-phone" style="font-size:12px;"></i></span>
                  <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                         value="{{ old('no_hp') }}" placeholder="+62 8xx xxxx xxxx" required>
                  @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>

              <div class="col-md-6">
                <label>Password <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);"><i class="fa fa-lock" style="font-size:12px;"></i></span>
                  <input type="password" name="password" id="pwd1"
                         class="form-control @error('password') is-invalid @enderror"
                         placeholder="Min. 8 karakter" required minlength="8">
                  <button type="button" class="input-group-text" style="border-color:var(--border);background:var(--white);cursor:pointer;" onclick="togglePwd('pwd1','ico1')">
                    <i id="ico1" class="fa fa-eye-slash" style="font-size:11px;color:var(--text-muted);"></i>
                  </button>
                  @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>

              <div class="col-md-6">
                <label>Konfirmasi Password <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);"><i class="fa fa-lock" style="font-size:12px;"></i></span>
                  <input type="password" name="password_confirmation" id="pwd2"
                         class="form-control" placeholder="Ulangi password" required>
                  <button type="button" class="input-group-text" style="border-color:var(--border);background:var(--white);cursor:pointer;" onclick="togglePwd('pwd2','ico2')">
                    <i id="ico2" class="fa fa-eye-slash" style="font-size:11px;color:var(--text-muted);"></i>
                  </button>
                </div>
              </div>

              <div class="col-12 mt-2">
                <button type="submit" class="btn btn-primary w-100 py-3">
                  <i class="fa fa-user-plus me-2"></i>Buat Akun
                </button>
              </div>
            </div>
          </form>

          <div class="text-center pt-3 mt-2" style="border-top:1px solid var(--border);">
            <p style="font-size:13.5px;color:var(--text-muted);" class="mb-0">
              Sudah punya akun?
              <a href="{{ route('login') }}" class="fw-bold" style="color:var(--primary);">Masuk →</a>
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
function togglePwd(id, ico) {
  const input = document.getElementById(id);
  const icon  = document.getElementById(ico);
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('fa-eye-slash','fa-eye');
  } else {
    input.type = 'password';
    icon.classList.replace('fa-eye','fa-eye-slash');
  }
}
</script>
@endsection
