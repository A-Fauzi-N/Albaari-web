@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Tentang Kami', 'crumbs' => [['Tentang Kami', '#']]])

{{-- About --}}
<section class="section-gap">
  <div class="container">
    <div class="row g-5 align-items-center">

      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="about-img-stack" style="min-height:420px;">
          <div class="about-badge-float">
            <div class="num">{{ date('Y') - 2019 }}+</div>
            <p>Tahun Berdiri</p>
          </div>
          <img class="img-main position-absolute w-100 h-100 pt-5 pe-5"
               src="{{ asset('img/about-1.jpg') }}" alt="{{ $setting->nama_organisasi }}"
               style="object-fit:cover;">
          <img class="img-thumb" src="{{ asset('img/about-2.jpg') }}" alt="">
        </div>
      </div>

      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.25s">
        <span class="section-label">Tentang Kami</span>
        <h2 class="section-title mt-2 mb-4">{{ $setting->nama_organisasi }}</h2>
        <div class="about-highlight-box mb-5">
          <p>{{ $setting->deskripsi ?? 'Lembaga sosial yang bergerak di bidang kemanusiaan, pendidikan, dan pemberdayaan masyarakat.' }}</p>
        </div>

        <div class="row g-4 mb-5">
          <div class="col-6">
            <div class="p-4 rounded-3 h-100" style="background:var(--light);border:1px solid var(--border);">
              <div class="mb-2" style="color:var(--primary);font-size:22px;"><i class="fa fa-eye"></i></div>
              <h6 class="fw-bold mb-2">Visi</h6>
              <p class="mb-0" style="font-size:13.5px;color:var(--text-light);">
                {{ $setting->visi ?? 'Menjadi lembaga sosial terpercaya yang berkontribusi nyata bagi kesejahteraan masyarakat.' }}
              </p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 rounded-3 h-100" style="background:var(--light);border:1px solid var(--border);">
              <div class="mb-2" style="color:var(--secondary);font-size:22px;"><i class="fa fa-bullseye"></i></div>
              <h6 class="fw-bold mb-2">Misi</h6>
              <p class="mb-0" style="font-size:13.5px;color:var(--text-light);white-space:pre-line;">
                {{ $setting->misi ?? 'Mengelola dan menyalurkan donasi secara transparan dan bertanggung jawab.' }}
              </p>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 flex-wrap">
          <a class="btn btn-primary py-3 px-4 d-inline-flex align-items-center justify-content-center gap-2" href="{{ url('/causes') }}">
            Lihat Kegiatan <i class="fa fa-arrow-right" style="font-size:11px;"></i>
          </a>
          <a class="btn btn-outline-primary py-3 px-4 d-inline-flex align-items-center justify-content-center" href="{{ url('/contact') }}">Hubungi Kami</a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Stats --}}
<section class="section-gap-sm" style="background:var(--light);">
  <div class="container">
    <div class="row g-4 text-center">
      @foreach([
        ['fa-users','Penerima Manfaat', $statPenerima, 'green'],
        ['fa-calendar-check','Kegiatan Berjalan', $statProgram, 'amber'],
        ['fa-hands-helping','Relawan Aktif', $statRelawan, 'teal'],
        ['fa-map-marker-alt','Daerah Dikunjungi', $statKegiatan, 'blue'],
      ] as [$icon,$label,$val,$c])
      <div class="col-6 col-md-3 wow fadeInUp">
        <div class="transp-card {{ $c }}">
          <div class="tc-icon"><i class="fa {{ $icon }}"></i></div>
          <h3 class="counter" data-target="{{ intval($val) }}">{{ $val }}</h3>
          <p>{{ $label }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Tim --}}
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
