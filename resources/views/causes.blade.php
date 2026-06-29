@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Kegiatan Kami', 'crumbs' => [['Kegiatan', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:540px;">
      <span class="section-label">Program Aktif</span>
      <h2 class="section-title mt-2 mb-3">Kegiatan Sosial yang Sedang Berjalan</h2>
    </div>

    <div class="row g-4">
      @forelse($kegiatan as $item)
      <div class="col-lg-4 col-md-6 wow fadeInUp">
        <a href="{{ url('/kegiatan/'.$item->id) }}" class="text-decoration-none d-block h-100">
          <div class="causes-item d-flex flex-column bg-white h-100"
               style="border-radius:var(--radius);border-top:4px solid var(--primary);overflow:hidden;cursor:pointer;">
            <div class="text-center p-4 pt-0">
              <div class="d-inline-block bg-primary text-white rounded-bottom pb-1 px-3 mb-3" style="font-size:13px;">
                {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : '-' }}
              </div>
              <h5 class="mb-2" style="font-size:1.05rem;line-height:1.4;color:var(--dark);">{{ $item->nama_kegiatan }}</h5>
              <p style="font-size:13.5px;color:var(--text-light);">{{ Str::limit($item->deskripsi, 100) }}</p>
            </div>
            <div class="position-relative mt-auto" style="overflow:hidden;">
              @php $img = is_array($item->gambar) ? ($item->gambar[0] ?? null) : ($item->gambar ?: null); @endphp
              <img class="w-100 causes-img-zoom"
                   src="{{ $img ? asset('storage/'.$img) : asset('img/courses-1.jpg') }}"
                   alt="{{ $item->nama_kegiatan }}"
                   style="height:210px;object-fit:cover;display:block;transition:transform .4s ease;">
              {{-- Hover overlay --}}
              <div class="causes-overlay">
                <span class="btn btn-primary py-2 px-4 d-inline-flex align-items-center gap-2">
                  Selengkapnya <i class="fa fa-arrow-right" style="font-size:10px;"></i>
                </span>
              </div>
            </div>
          </div>
        </a>
      </div>
      @empty
      <div class="col-12 text-center py-5" style="color:var(--text-muted);">
        <i class="fa fa-calendar-times fa-3x mb-3 d-block" style="opacity:.3;"></i>
        Belum ada kegiatan yang tersedia saat ini.
      </div>
      @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
      {{ $kegiatan->links() }}
    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
