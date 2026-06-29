@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Cek Status Donasi', 'crumbs' => [['Cek Status', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">

        <div class="text-center mb-5 wow fadeInUp">
          <span class="section-label">Transparansi</span>
          <h2 class="section-title mt-2 mb-3">Lacak Status Donasi Anda</h2>
          <p class="section-subtitle mx-auto">Masukkan nama atau email yang Anda gunakan saat berdonasi.</p>
        </div>

        {{-- Search form --}}
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-soft border mb-4 wow fadeInUp" style="border-color:var(--border)!important;">
          <form method="GET" action="{{ route('cek.status') }}">
            <label class="fw-semibold mb-2 d-block">Nama atau Email Donatur</label>
            <div class="d-flex gap-2">
              <div class="input-group">
                <span class="input-group-text" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);">
                  <i class="fa fa-search"></i>
                </span>
                <input type="text" class="form-control" name="email" value="{{ request('email') }}"
                       placeholder="Contoh: Ahmad Fauzi atau ahmad@email.com" required>
              </div>
              <button type="submit" class="btn btn-primary px-4 flex-shrink-0">Cari</button>
            </div>
            <div class="form-text mt-2">Pencarian berdasarkan nama atau email yang digunakan saat mengisi form donasi.</div>
          </form>
        </div>

        {{-- Guest notice --}}
        @if($isGuest && !is_null($donasi))
        <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-4" style="background:#fffbeb;border:1px solid rgba(232,143,50,.3);font-size:13px;">
          <i class="fa fa-lock" style="color:var(--secondary);font-size:15px;margin-top:2px;flex-shrink:0;"></i>
          <div>
            <strong>Mode Publik</strong> — nama donatur ditampilkan dalam format tersensor.
            <a href="{{ route('login') }}" class="fw-bold ms-1" style="color:var(--primary);">Login</a> untuk melihat data lengkap Anda.
          </div>
        </div>
        @endif

        {{-- Hasil --}}
        @if(!is_null($donasi))
          @if($donasi->count() > 0)
          <div class="mb-4 wow fadeInUp">
            <p class="fw-bold mb-3" style="font-size:14px;">
              <i class="fa fa-check-circle text-success me-2"></i>
              Ditemukan <strong>{{ $donasi->count() }}</strong> data donasi
            </p>
            <div class="d-flex flex-column gap-3">
              @foreach($donasi as $d)
              @php
                // Sensor nama jika guest
                if ($isGuest) {
                    $namaTampil = collect(explode(' ', trim($d->nama_donatur ?? 'Anonim')))
                        ->map(fn($k) => strlen($k) <= 2 ? $k : substr($k,0,1).str_repeat('*',strlen($k)-2).substr($k,-1))
                        ->join(' ');
                } else {
                    $namaTampil = $d->nama_donatur ?? 'Anonim';
                }
              @endphp
              <div class="status-result-card {{ $d->status === 'valid' ? 'valid' : ($d->status === 'ditolak' ? 'ditolak' : 'pending') }}">
                <div class="row align-items-center g-3">
                  <div class="col-md-8">
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <div style="width:30px;height:30px;border-radius:50%;background:var(--primary-light);color:var(--primary);font-weight:700;font-size:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        {{ strtoupper(substr($d->nama_donatur ?? 'A', 0, 1)) }}
                      </div>
                      <h6 class="fw-bold mb-0" style="font-size:14px;">{{ $namaTampil }}</h6>
                    </div>
                    <p class="mb-1" style="font-size:13px;color:var(--text-light);">
                      <i class="fa fa-tag me-1"></i>{{ $d->jenisDonasi->nama_jenis ?? 'Donasi Uang' }}
                      @if($d->nominal)
                        — <span class="fw-bold" style="color:var(--primary);">Rp {{ number_format($d->nominal,0,',','.') }}</span>
                      @endif
                    </p>
                    <p class="mb-0" style="font-size:12.5px;color:var(--text-muted);">
                      <i class="fa fa-calendar me-1"></i>{{ $d->created_at->format('d M Y, H:i') }} WIB
                    </p>
                  </div>
                  <div class="col-md-4 text-md-end">
                    @if($d->status === 'valid')
                      <span class="badge rounded-pill px-3 py-2" style="background:#e6f9f2;color:#0a7a4e;font-size:12px;"><i class="fa fa-check me-1"></i>Terverifikasi</span>
                    @elseif($d->status === 'ditolak')
                      <span class="badge rounded-pill px-3 py-2" style="background:#fef0ee;color:#b91c1c;font-size:12px;"><i class="fa fa-times me-1"></i>Ditolak</span>
                      @if(!$isGuest)
                      <p class="mt-1 mb-0" style="font-size:11.5px;color:var(--text-muted);">Hubungi kami untuk info lebih lanjut</p>
                      @endif
                    @else
                      <span class="badge rounded-pill px-3 py-2" style="background:#fffbeb;color:#92400e;font-size:12px;"><i class="fa fa-clock me-1"></i>Menunggu Verifikasi</span>
                      <p class="mt-1 mb-0" style="font-size:11.5px;color:var(--text-muted);">Diproses 1–2 hari kerja</p>
                    @endif
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @else
          <div class="bg-white rounded-4 p-5 shadow-soft border text-center mb-4 wow fadeInUp" style="border-color:var(--border)!important;">
            <i class="fa fa-search fa-3x mb-3 d-block" style="color:var(--border);"></i>
            <h5 class="fw-bold mb-2">Data Tidak Ditemukan</h5>
            <p class="mb-4" style="color:var(--text-muted);">Pastikan nama atau email sama dengan saat Anda mengisi form donasi.</p>
            <a href="{{ url('/donate') }}" class="btn btn-primary px-4">Donasi Sekarang</a>
          </div>
          @endif
        @endif

        {{-- Info box --}}
        <div class="p-4 rounded-3 wow fadeInUp" style="background:var(--light);border:1px solid var(--border);">
          <p class="fw-bold mb-3" style="font-size:13.5px;">
            <i class="fa fa-info-circle text-primary me-2"></i>Informasi Verifikasi
          </p>
          <div class="d-flex flex-column gap-2" style="font-size:13px;">
            @foreach([
              ['text-warning fa-clock','Menunggu Verifikasi','Donasi diterima, sedang diproses tim kami (1–2 hari kerja)'],
              ['text-success fa-check-circle','Terverifikasi','Donasi telah dikonfirmasi dan akan disalurkan'],
              ['text-danger fa-times-circle','Ditolak','Bukti transfer tidak valid, silakan hubungi kami'],
            ] as [$c,$s,$dd])
            <div class="d-flex gap-2 align-items-start">
              <i class="fa {{ $c }} mt-1" style="font-size:12px;flex-shrink:0;"></i>
              <span><strong>{{ $s }}:</strong> <span style="color:var(--text-light);">{{ $dd }}</span></span>
            </div>
            @endforeach
            <div class="d-flex gap-2 align-items-center mt-1">
              <i class="fab fa-whatsapp text-success" style="font-size:13px;flex-shrink:0;"></i>
              @php $noWa = preg_replace('/\D/','', $setting->telepon??'6281234567890'); @endphp
              <span>Butuh bantuan? <a href="https://wa.me/{{ $noWa }}" target="_blank" class="fw-semibold" style="color:var(--primary);">Hubungi via WhatsApp</a></span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
