@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Program Kami', 'crumbs' => [['Program', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:540px;">
      <span class="section-label">Fokus Kami</span>
      <h2 class="section-title mt-2 mb-3">Tiga Pilar Program</h2>
      <p class="section-subtitle mx-auto">Klik kartu program untuk melihat penjelasan lengkap.</p>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach([
        ['icon-1.png','fa-graduation-cap','Pendidikan','pendidikan','Membantu akses pendidikan bagi anak-anak dari keluarga kurang mampu melalui beasiswa dan pendampingan.'],
        ['icon-2.png','fa-heartbeat','Kesehatan','kesehatan','Meningkatkan kualitas hidup masyarakat melalui layanan kesehatan yang lebih mudah diakses dan terjangkau.'],
        ['icon-3.png','fa-hands-helping','Kemanusiaan','kemanusiaan','Respons cepat terhadap kondisi darurat dan bantuan sosial bagi masyarakat yang membutuhkan pertolongan segera.'],
      ] as [$ico,$fai,$name,$id,$desc])
      <div class="col-lg-4 col-md-6 wow fadeInUp">
        {{-- Seluruh card adalah tombol toggle --}}
        <div class="service-item p-4 p-md-5 text-center h-100 d-flex flex-column align-items-center toggle-detail"
             data-target="{{ $id }}" role="button" style="cursor:pointer;">
          <div class="mb-4" style="width:80px;height:80px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;pointer-events:none;">
            <img src="{{ asset('img/'.$ico) }}" width="44" alt="{{ $name }}">
          </div>
          <h5 class="mb-3" style="pointer-events:none;">{{ $name }}</h5>
          <p class="mb-auto" style="font-size:14px;color:var(--text-light);pointer-events:none;">{{ $desc }}</p>
          <div class="mt-4 btn btn-outline-primary btn-sm px-4 detail-btn-{{ $id }}" style="pointer-events:none;">
            Lihat Detail <i class="fa fa-arrow-right" style="font-size:11px;"></i>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    {{-- Detail panels --}}
    <div class="row justify-content-center mt-2">
      @foreach([
        ['pendidikan','icon-1.png','Pendidikan','Program pendidikan Albaari Foundation bertujuan meningkatkan akses pendidikan bagi anak-anak dari keluarga kurang mampu. Kami percaya pendidikan adalah fondasi utama membangun masa depan yang lebih baik.','Melalui program ini, kami menyediakan beasiswa, perlengkapan sekolah, kelas tambahan, dan pendampingan relawan secara berkelanjutan.','Kami juga mendorong keterlibatan masyarakat agar setiap anak memiliki kesempatan yang sama untuk berkembang dan meraih cita-cita.'],
        ['kesehatan','icon-2.png','Kesehatan','Program kesehatan difokuskan pada peningkatan kualitas hidup masyarakat melalui layanan yang lebih mudah diakses dan terjangkau, terutama di wilayah dengan fasilitas medis terbatas.','Kegiatan meliputi pengobatan gratis, pemeriksaan kesehatan rutin, dan edukasi pola hidup sehat.','Kami berharap masyarakat dapat hidup lebih sehat, produktif, dan sadar akan pentingnya menjaga kesehatan diri dan lingkungan.'],
        ['kemanusiaan','icon-3.png','Kemanusiaan','Program kemanusiaan adalah bentuk respons cepat terhadap kondisi darurat seperti bencana alam, krisis sosial, dan situasi yang membutuhkan bantuan segera.','Bantuan meliputi distribusi sembako, logistik, dan dukungan pemulihan pascabencana bersama relawan.','Dengan semangat solidaritas, kami berkomitmen hadir membantu masyarakat dan menciptakan dampak sosial yang nyata dan berkelanjutan.'],
      ] as [$id,$ico,$name,$p1,$p2,$p3])
      <div id="detail-{{ $id }}" class="col-lg-10 d-none">
        <div class="detail-box mt-4">
          <div class="row g-4 align-items-center">
            <div class="col-md-2 text-center">
              <div style="width:72px;height:72px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;margin:0 auto;">
                <img src="{{ asset('img/'.$ico) }}" width="42" alt="{{ $name }}">
              </div>
              <p class="fw-bold mb-0 mt-2" style="color:var(--primary);font-size:14px;">{{ $name }}</p>
            </div>
            <div class="col-md-10">
              <p>{{ $p1 }}</p>
              <p>{{ $p2 }}</p>
              <p class="mb-0">{{ $p3 }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-5 wow fadeInUp">
      <a href="{{ url('/donate') }}" class="btn btn-primary py-3 px-5">
        <i class="fa fa-heart" style="font-size:12px;"></i> Dukung Program Kami
      </a>
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
