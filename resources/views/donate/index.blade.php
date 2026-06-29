@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Pilih Cara Berdonasi', 'crumbs' => [['Donasi', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:520px;">
      <span class="section-label">Donasi</span>
      <h2 class="section-title mt-2 mb-3">Bagaimana Anda Ingin Berkontribusi?</h2>
      <p class="section-subtitle mx-auto">Setiap bentuk kontribusi sangat berarti. Pilih cara yang paling sesuai untuk Anda.</p>
    </div>

    <div class="row g-4 justify-content-center mb-5">
      @foreach([
        ['fa-donate','Donasi Uang','/donate/uang','Berikan kontribusi finansial via QRIS untuk mendukung program sosial kami.','Donasi Sekarang'],
        ['fa-box-open','Donasi Barang','/donate/barang','Salurkan barang layak pakai untuk membantu mereka yang membutuhkan.','Donasikan Barang'],
        ['fa-hands-helping','Program PLP','/donate/plp','Terlibat langsung sebagai relawan dalam kegiatan sosial di lapangan.','Daftar Relawan'],
      ] as [$icon,$title,$url,$desc,$cta])
      <div class="col-lg-4 col-md-6 wow fadeInUp">
        <a href="{{ url($url) }}" class="text-decoration-none d-block h-100">
          <div class="donate-type-card">
            <div class="icon-wrap"><i class="fa {{ $icon }}"></i></div>
            <h5 class="mb-2">{{ $title }}</h5>
            <p class="mb-auto" style="color:var(--text-light);font-size:14px;">{{ $desc }}</p>
            <span class="btn btn-outline-primary btn-sm mt-3">{{ $cta }} →</span>
          </div>
        </a>
      </div>
      @endforeach
    </div>

    {{-- Trust --}}
    <div class="row g-4 pt-5" style="border-top:1px solid var(--border);">
      @foreach([
        ['fa-shield-alt','Aman & Terverifikasi','Semua donasi dicatat dan diaudit secara transparan oleh tim kami.'],
        ['fa-receipt','Bukti Transfer','Setiap donasi dikonfirmasi dengan bukti yang jelas dan tercatat.'],
        ['fa-bullseye','Tepat Sasaran','Dana disalurkan langsung ke program yang membutuhkan.'],
      ] as [$icon,$title,$desc])
      <div class="col-md-4 text-center wow fadeInUp">
        <div style="width:56px;height:56px;border-radius:16px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:20px;margin:0 auto 14px;">
          <i class="fa {{ $icon }}"></i>
        </div>
        <h6 class="fw-bold mb-1">{{ $title }}</h6>
        <p style="font-size:13.5px;color:var(--text-light);margin:0;">{{ $desc }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
