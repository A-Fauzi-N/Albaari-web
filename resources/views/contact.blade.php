@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Hubungi Kami', 'crumbs' => [['Kontak', '#']]])

<section class="section-gap">
  <div class="container">

    {{-- Info cards --}}
    <div class="row g-4 mb-5">
      @foreach([
        ['fa-map-marker-alt','Alamat', $setting->alamat ?? 'Belum diatur'],
        ['fa-phone-alt','Telepon', $setting->telepon ?? 'Belum diatur'],
        ['fa-envelope','Email', $setting->email ?? 'Belum diatur'],
      ] as [$icon,$label,$val])
      <div class="col-md-4 wow fadeInUp">
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fa {{ $icon }}"></i></div>
          <div>
            <p class="fw-bold mb-1" style="font-size:13.5px;color:var(--dark);">{{ $label }}</p>
            <p style="font-size:13.5px;color:var(--text-light);margin:0;">{{ $val }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="row g-5">
      {{-- Form --}}
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <span class="section-label">Kirim Pesan</span>
        <h2 class="section-title mt-2 mb-2">Ada Pertanyaan?</h2>
        <p class="section-subtitle mb-4">Isi formulir berikut dan tim kami akan merespons dalam 1×24 jam kerja.</p>
        <div class="row g-3">
          <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Nama Anda">
          </div>
          <div class="col-md-6">
            <input type="email" class="form-control" placeholder="Email Anda">
          </div>
          <div class="col-12">
            <input type="text" class="form-control" placeholder="Subjek">
          </div>
          <div class="col-12">
            <textarea class="form-control" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
          </div>
          <div class="col-12">
            <button class="btn btn-primary py-3 px-5">
              Kirim Pesan <i class="fa fa-paper-plane ms-2" style="font-size:12px;"></i>
            </button>
          </div>
        </div>
      </div>

      {{-- Map --}}
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
        <div class="overflow-hidden" style="height:440px;border-radius:var(--radius);border:1px solid var(--border);">
          <iframe class="w-100 h-100"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.54399581876!2d106.7597613!3d-6.2297465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta!5e0!3m2!1sen!2sid!4v1680000000000"
            frameborder="0" style="border:0;" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
