@extends('layouts.app')
@section('content')

<div class="error-404 d-flex align-items-center" style="min-height:80vh;">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-6 wow fadeInUp">
        <div class="err-num">404</div>
        <div class="err-icon mb-4">
          <i class="fa fa-map-signs"></i>
        </div>
        <h2 class="fw-bold mb-3">Halaman Tidak Ditemukan</h2>
        <p class="section-subtitle mx-auto mb-5">
          Maaf, halaman yang Anda cari tidak ada atau telah dipindahkan. Silakan kembali ke beranda.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
          <a href="{{ url('/') }}" class="btn btn-primary py-3 px-5">
            <i class="fa fa-home me-2"></i>Kembali ke Beranda
          </a>
          <a href="{{ url('/contact') }}" class="btn btn-outline-primary py-3 px-4">
            Hubungi Kami
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
