@extends('layouts.app')
@section('content')

<div style="min-height:100vh;background:var(--light);display:flex;align-items:center;padding:100px 0 60px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="auth-card wow fadeInUp">

          <div class="auth-logo">
            <div class="dot"><i class="fa fa-lock-open"></i></div>
            <h2 class="fw-bold mb-1" style="font-family:'Playfair Display',serif;font-size:1.7rem;">
              <span class="logo-albaari">{{ explode(' ', $setting->nama_organisasi)[0] }}</span><span
                class="logo-foundation"> {{ implode(' ', array_slice(explode(' ', $setting->nama_organisasi), 1)) ?: 'Foundation' }}</span>
            </h2>
            <p style="font-size:13.5px;color:var(--text-muted);">Buat password baru</p>
          </div>

          @if($errors->any())
          <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $e)<div><i class="fa fa-circle me-1" style="font-size:8px;"></i>{{ $e }}</div>@endforeach
          </div>
          @endif

          <form method="POST" action="{{ route('password.reset') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="mb-3">
              <label>Email</label>
              <input type="text" class="form-control bg-light" value="{{ $email }}" disabled>
            </div>

            <div class="mb-3">
              <label>Password Baru <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);">
                  <i class="fa fa-lock" style="font-size:13px;"></i>
                </span>
                <input type="password" name="password" id="pwd1"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter" required minlength="8">
                <button type="button" class="input-group-text"
                        style="border-color:var(--border);background:white;cursor:pointer;"
                        onclick="togglePwd('pwd1','i1')">
                  <i id="i1" class="fa fa-eye-slash" style="font-size:11px;color:var(--text-muted);"></i>
                </button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              {{-- Indikator kekuatan password --}}
              <div class="mt-2">
                <div style="height:4px;border-radius:4px;background:var(--border);overflow:hidden;">
                  <div id="pwd-strength-bar" style="height:100%;width:0;border-radius:4px;transition:all .3s;"></div>
                </div>
                <p id="pwd-strength-text" style="font-size:11.5px;color:var(--text-muted);margin-top:4px;"></p>
              </div>
            </div>

            <div class="mb-4">
              <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);">
                  <i class="fa fa-lock" style="font-size:13px;"></i>
                </span>
                <input type="password" name="password_confirmation" id="pwd2"
                       class="form-control" placeholder="Ulangi password baru" required>
                <button type="button" class="input-group-text"
                        style="border-color:var(--border);background:white;cursor:pointer;"
                        onclick="togglePwd('pwd2','i2')">
                  <i id="i2" class="fa fa-eye-slash" style="font-size:11px;color:var(--text-muted);"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3">
              <i class="fa fa-check-circle me-2"></i>Simpan Password Baru
            </button>
          </form>

          <div class="text-center mt-4 pt-3" style="border-top:1px solid var(--border);">
            <a href="{{ route('login') }}" style="font-size:13.5px;color:var(--text-muted);">
              <i class="fa fa-arrow-left me-1"></i>Kembali ke Login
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
  input.type = input.type === 'password' ? 'text' : 'password';
  icon.classList.toggle('fa-eye-slash');
  icon.classList.toggle('fa-eye');
}

// Password strength indicator
document.getElementById('pwd1').addEventListener('input', function () {
  const val = this.value;
  const bar  = document.getElementById('pwd-strength-bar');
  const text = document.getElementById('pwd-strength-text');
  let score  = 0;
  if (val.length >= 8)  score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const map = [
    { width:'0%',   color:'',              label:'' },
    { width:'25%',  color:'#e05252',       label:'Lemah' },
    { width:'50%',  color:'var(--secondary)', label:'Cukup' },
    { width:'75%',  color:'#3b82f6',       label:'Kuat' },
    { width:'100%', color:'#0daa6e',       label:'Sangat Kuat' },
  ];
  bar.style.width  = map[score].width;
  bar.style.background = map[score].color;
  text.textContent = val.length > 0 ? ('Kekuatan: ' + map[score].label) : '';
  text.style.color = map[score].color;
});
</script>
@endsection
