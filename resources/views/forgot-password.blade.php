@extends('layouts.app')
@section('content')

<div style="min-height:100vh;background:var(--light);display:flex;align-items:center;padding:100px 0 60px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="auth-card wow fadeInUp">

          {{-- Logo --}}
          <div class="auth-logo">
            <div class="dot"><i class="fa fa-key"></i></div>
            <h2 class="fw-bold mb-1" style="font-family:'Playfair Display',serif;font-size:1.7rem;">
              <span class="logo-albaari">{{ explode(' ', $setting->nama_organisasi)[0] }}</span><span
                class="logo-foundation"> {{ implode(' ', array_slice(explode(' ', $setting->nama_organisasi), 1)) ?: 'Foundation' }}</span>
            </h2>
            <p style="font-size:13.5px;color:var(--text-muted);">Reset password akun Anda</p>
          </div>

          {{-- Status: sudah terkirim --}}
          @if(session('status') === 'sent')
            @if(session('sent'))
            {{-- Email berhasil dikirim --}}
            <div class="text-center py-2">
              <div style="width:64px;height:64px;border-radius:50%;background:#e6f9f2;color:#0daa6e;font-size:26px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fa fa-envelope-open-text"></i>
              </div>
              <h5 class="fw-bold mb-2">Cek Email Anda</h5>
              <p style="font-size:14px;color:var(--text-muted);">
                Link reset password telah dikirim ke <strong>{{ session('email') }}</strong>.<br>
                Berlaku selama <strong>60 menit</strong>.
              </p>
              <p style="font-size:13px;color:var(--text-muted);" class="mt-3">
                Tidak menerima email? Cek folder spam atau
                <a href="{{ route('password.forgot') }}" style="color:var(--primary);">coba kirim ulang</a>.
              </p>
            </div>
            @else
            {{-- Mail belum dikonfigurasi — tampilkan link langsung (dev mode) --}}
            <div class="p-3 rounded-3 mb-4" style="background:#fffbeb;border:1px solid rgba(232,143,50,.3);">
              <p class="fw-bold mb-1" style="font-size:13px;color:#92400e;">
                <i class="fa fa-exclamation-triangle me-2"></i>Mail belum dikonfigurasi
              </p>
              <p style="font-size:12.5px;color:#92400e;" class="mb-2">
                SMTP belum diatur. Gunakan link di bawah untuk reset password (hanya tampil di mode development):
              </p>
              <a href="{{ session('resetUrl') }}" class="btn btn-primary btn-sm w-100">
                <i class="fa fa-key me-1"></i>Klik untuk Reset Password
              </a>
              <p style="font-size:11.5px;color:#92400e;" class="mt-2 mb-0">
                Untuk aktifkan email asli, isi <code>MAIL_*</code> di file <code>.env</code>.
              </p>
            </div>
            @endif

            <div class="text-center mt-3" style="border-top:1px solid var(--border);padding-top:16px;">
              <a href="{{ route('login') }}" style="font-size:13.5px;color:var(--primary);">
                <i class="fa fa-arrow-left me-1"></i>Kembali ke Login
              </a>
            </div>

          @else
          {{-- Form input email --}}
          @if($errors->any())
          <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $e)<div><i class="fa fa-circle me-1" style="font-size:8px;"></i>{{ $e }}</div>@endforeach
          </div>
          @endif

          <p style="font-size:14px;color:var(--text-muted);" class="mb-4">
            Masukkan email yang terdaftar. Kami akan mengirimkan link untuk membuat password baru.
          </p>

          <form method="POST" action="{{ route('password.forgot.send') }}">
            @csrf
            <div class="mb-4">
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

            <button type="submit" class="btn btn-primary w-100 py-3">
              <i class="fa fa-paper-plane me-2"></i>Kirim Link Reset
            </button>
          </form>

          <div class="text-center mt-4 pt-3" style="border-top:1px solid var(--border);">
            <a href="{{ route('login') }}" style="font-size:13.5px;color:var(--text-muted);">
              <i class="fa fa-arrow-left me-1"></i>Kembali ke Login
            </a>
          </div>
          @endif

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
