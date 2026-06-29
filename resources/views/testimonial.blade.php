@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Testimoni', 'crumbs' => [['Testimoni', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:500px;">
      <span class="section-label">Testimoni</span>
      <h2 class="section-title mt-2 mb-3">Kata Mereka tentang {{ $setting->nama_organisasi }}</h2>
    </div>

    @if($testimonis->count() > 0)
    <div class="row g-4">
      @foreach($testimonis as $t)
      <div class="col-lg-4 col-md-6 wow fadeInUp">
        <div class="testimonial-grid-card h-100 d-flex flex-column">
          <span class="quote-mark">&ldquo;</span>
          <div class="stars mb-2">@for($i=0;$i<($t->rating??5);$i++)★@endfor</div>
          <p style="font-size:14px;color:var(--text-light);flex:1;">"{{ $t->isi }}"</p>
          <div class="d-flex align-items-center gap-3 mt-3 pt-3" style="border-top:1px solid var(--border);">
            @if($t->foto)
              <img src="{{ asset('storage/'.$t->foto) }}" alt="{{ $t->nama }}" style="width:46px;height:46px;border-radius:50%;object-fit:cover;border:2px solid var(--primary-light);">
            @else
              <div style="width:46px;height:46px;border-radius:50%;background:var(--primary);color:white;font-weight:700;font-size:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ strtoupper(substr($t->nama,0,1)) }}</div>
            @endif
            <div>
              <p class="fw-bold mb-0" style="font-size:14px;color:var(--dark);">{{ $t->nama }}</p>
              <p class="mb-0" style="font-size:12px;color:var(--text-muted);">{{ $t->jabatan }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="text-center py-5" style="color:var(--text-muted);">
      <i class="fa fa-comment-alt fa-3x mb-3 d-block" style="opacity:.3;"></i>Belum ada testimoni.
    </div>
    @endif
  </div>
</section>

{{-- Form Testimoni --}}
<section class="section-gap-sm" style="background:var(--light);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        @if(session('success'))
          <div class="alert alert-success mb-4"><i class="fa fa-check-circle me-2"></i>{{ session('success') }}</div>
        @endif

        @auth
        <div class="bg-white rounded-4 p-5 shadow-soft border" style="border-color:var(--border)!important;">
          <div class="text-center mb-4">
            <span class="section-label">Bagikan Pengalaman</span>
            <h4 class="mt-2 mb-1">Tulis Testimoni Anda</h4>
            <p style="font-size:13.5px;color:var(--text-muted);">Akan ditampilkan setelah disetujui admin.</p>
          </div>

          @if($errors->any())
          <div class="alert alert-danger mb-4">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
          @endif

          <form method="POST" action="{{ route('testimoni.store') }}" enctype="multipart/form-data">
            @csrf
            {{-- [AUTOFILL] Banner info akun --}}
            <div class="alert d-flex align-items-center gap-2 py-2 px-3 mb-3"
                 style="background:var(--primary-light);border:1px solid rgba(1,179,170,.25);border-radius:10px;font-size:13px;">
              <i class="fa fa-check-circle" style="color:var(--primary);"></i>
              <span>Mengirim sebagai <strong>{{ auth()->user()->name }}</strong></span>
            </div>
            <div class="mb-3">
              <label>Nama</label>
              {{-- Nama diambil dari akun, tidak bisa diubah --}}
              <input type="text" class="form-control bg-light"
                     value="{{ auth()->user()->name }}" disabled>
            </div>
            <div class="mb-3">
              <label>Email</label>
              {{-- Email diambil dari akun, tidak bisa diubah --}}
              <input type="text" class="form-control bg-light"
                     value="{{ auth()->user()->email }}" disabled>
            </div>
            <div class="mb-3">
              <label>Profesi / Jabatan <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                     name="jabatan"
                     value="{{ old('jabatan') }}"
                     placeholder="Contoh: Donatur, Relawan" required>
              @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label>Rating <span class="text-danger">*</span></label>
              <div class="d-flex gap-3 flex-wrap">
                @for($i=1;$i<=5;$i++)
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="rating" id="r{{$i}}" value="{{$i}}" {{ old('rating',5)==$i?'checked':'' }} required>
                  <label class="form-check-label" for="r{{$i}}">{{$i}} <i class="fa fa-star" style="color:var(--secondary);font-size:11px;"></i></label>
                </div>
                @endfor
              </div>
            </div>
            <div class="mb-3">
              <label>Testimoni <span class="text-danger">*</span></label>
              <textarea class="form-control @error('isi') is-invalid @enderror" name="isi" rows="4"
                        placeholder="Ceritakan pengalaman Anda..." minlength="20" maxlength="500" required>{{ old('isi') }}</textarea>
              <div class="form-text">Minimal 20, maksimal 500 karakter.</div>
              @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
              <label>Foto Profil <span class="text-muted fw-normal">(opsional)</span></label>
              <input type="file" class="form-control" name="foto" accept="image/*">
              <div class="form-text">JPG, PNG. Maks 1MB.</div>
            </div>
            <button class="btn btn-primary w-100 py-3">
              <i class="fa fa-paper-plane me-2"></i> Kirim Testimoni
            </button>
          </form>
        </div>
        @else
        <div class="bg-white rounded-4 p-5 shadow-soft border text-center" style="border-color:var(--border)!important;">
          <div class="success-icon-wrap mb-4">
            <div class="success-icon" style="background:var(--primary-light);color:var(--primary);">
              <i class="fa fa-comment-alt"></i>
            </div>
          </div>
          <h5 class="fw-bold mb-2">Ingin Berbagi Pengalaman?</h5>
          <p style="color:var(--text-muted);" class="mb-4">Login terlebih dahulu untuk mengirimkan testimoni Anda.</p>
          <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('login') }}" class="btn btn-primary px-4"><i class="fa fa-sign-in-alt me-1"></i> Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">Daftar Akun</a>
          </div>
        </div>
        @endauth
      </div>
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
