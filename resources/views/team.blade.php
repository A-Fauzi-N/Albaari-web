@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Tim Kami', 'crumbs' => [['Tim', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:500px;">
      <span class="section-label">Tim Kami</span>
      <h2 class="section-title mt-2 mb-3">Orang-Orang di Balik {{ $setting->nama_organisasi }}</h2>
    </div>
    <div class="row g-4">
      @forelse($tims as $tim)
      <div class="col-lg-3 col-md-6 wow fadeInUp">
        <div class="team-item position-relative overflow-hidden rounded">
          <div style="overflow:hidden;">
            <img class="img-fluid w-100"
                 src="{{ $tim->foto ? asset('storage/'.$tim->foto) : asset('img/team-1.jpg') }}"
                 alt="{{ $tim->nama }}" style="height:280px;object-fit:cover;">
          </div>
          <div class="team-text">
            <h5>{{ $tim->nama }}</h5>
            <p>{{ $tim->jabatan }}</p>
            <div class="team-social">
              @if($tim->facebook)<a class="btn" href="{{ $tim->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>@endif
              @if($tim->instagram)<a class="btn" href="{{ $tim->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>@endif
              @if($tim->linkedin)<a class="btn" href="{{ $tim->linkedin }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>@endif
              @if($tim->twitter)<a class="btn" href="{{ $tim->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>@endif
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 text-center py-5" style="color:var(--text-muted);">
        <i class="fa fa-users fa-3x mb-3 d-block" style="opacity:.3;"></i>Belum ada data tim.
      </div>
      @endforelse
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
