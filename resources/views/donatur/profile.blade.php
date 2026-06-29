@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Profil Saya', 'crumbs' => [['Dashboard', route('donatur.dashboard')], ['Profil', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">

        {{-- Avatar & info --}}
        <div class="text-center mb-4 wow fadeInUp">
          <div style="width:72px;height:72px;border-radius:50%;background:var(--primary);color:white;font-weight:700;font-size:28px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;box-shadow:0 6px 24px rgba(1,179,170,.3);">
            {{ strtoupper(substr($user->name,0,1)) }}
          </div>
          <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
          <p style="font-size:13px;color:var(--text-muted);">{{ $user->email }}</p>
          @if($user->no_hp)
          <p style="font-size:13px;color:var(--text-muted);"><i class="fa fa-phone me-1"></i>{{ $user->no_hp }}</p>
          @endif
        </div>

        @if(session('success'))
        <div class="alert alert-success mb-4 wow fadeInUp"><i class="fa fa-check-circle me-2"></i>{{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger mb-4 wow fadeInUp">
          @foreach($errors->all() as $e)<div><i class="fa fa-circle me-1" style="font-size:8px;"></i>{{ $e }}</div>@endforeach
        </div>
        @endif

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-soft border mb-4 wow fadeInUp" style="border-color:var(--border)!important;">
          <h6 class="fw-bold mb-4" style="font-size:14px;border-bottom:1px solid var(--border);padding-bottom:14px;">
            <i class="fa fa-user text-primary me-2"></i>Informasi Akun
          </h6>

          <form method="POST" action="{{ route('donatur.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label>Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $user->name) }}" required>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label>Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $user->email) }}" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
              <label>No HP / WhatsApp</label>
              <div class="input-group">
                <span class="input-group-text" style="border-color:var(--border);background:var(--light);font-size:13px;">
                  <i class="fa fa-phone" style="color:var(--primary);"></i>
                </span>
                <input type="text" name="no_hp"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp', $user->no_hp) }}"
                       placeholder="+62 8xx xxxx xxxx">
              </div>
              @error('no_hp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              <div class="form-text">Digunakan untuk mengisi form donasi secara otomatis.</div>
            </div>

            <hr style="border-color:var(--border);">

            <p class="fw-bold mb-3 mt-3" style="font-size:13.5px;">
              <i class="fa fa-lock text-primary me-2"></i>Ganti Password
              <span class="text-muted fw-normal">(kosongkan jika tidak ingin ganti)</span>
            </p>

            <div class="mb-3">
              <label>Password Baru</label>
              <div class="input-group">
                <input type="password" name="password" id="pwd1"
                       class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                <button type="button" class="input-group-text" style="border-color:var(--border);background:var(--white);cursor:pointer;" onclick="togglePwd('pwd1','i1')">
                  <i id="i1" class="fa fa-eye-slash" style="font-size:11px;color:var(--text-muted);"></i>
                </button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="mb-4">
              <label>Konfirmasi Password Baru</label>
              <div class="input-group">
                <input type="password" name="password_confirmation" id="pwd2" class="form-control" placeholder="Ulangi password baru">
                <button type="button" class="input-group-text" style="border-color:var(--border);background:var(--white);cursor:pointer;" onclick="togglePwd('pwd2','i2')">
                  <i id="i2" class="fa fa-eye-slash" style="font-size:11px;color:var(--text-muted);"></i>
                </button>
              </div>
            </div>

            <div class="d-flex gap-3">
              <button class="btn btn-primary px-4 py-2">
                <i class="fa fa-save me-2"></i>Simpan Perubahan
              </button>
              <a href="{{ route('donatur.dashboard') }}" class="btn btn-outline-secondary px-4 py-2">Kembali</a>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<script>
function togglePwd(id, ico) {
  const input = document.getElementById(id);
  const icon  = document.getElementById(ico);
  if (input.type === 'password') { input.type = 'text'; icon.classList.replace('fa-eye-slash','fa-eye'); }
  else { input.type = 'password'; icon.classList.replace('fa-eye','fa-eye-slash'); }
}
</script>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
