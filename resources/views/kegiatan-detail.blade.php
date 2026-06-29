@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Detail Kegiatan', 'crumbs' => [['Kegiatan', url('/causes')], [Str::limit($kegiatan->nama_kegiatan,30), '#']]])

<section class="section-gap">
  <div class="container">
    <div class="row g-5">

      {{-- Gambar & Share --}}
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        @php $gambarList = is_array($kegiatan->gambar) ? $kegiatan->gambar : ($kegiatan->gambar ? [$kegiatan->gambar] : []); @endphp

        @if(count($gambarList) > 0)
        <div id="kgCarousel" class="carousel slide mb-4" data-bs-ride="carousel"
             style="border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);">
          <div class="carousel-inner">
            @foreach($gambarList as $i => $img)
            <div class="carousel-item {{ $i===0?'active':'' }}">
              <img src="{{ asset('storage/'.$img) }}" class="d-block w-100"
                   alt="{{ $kegiatan->nama_kegiatan }}" style="height:420px;object-fit:cover;">
            </div>
            @endforeach
          </div>
          @if(count($gambarList) > 1)
          <button class="carousel-control-prev" type="button" data-bs-target="#kgCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#kgCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
          <div class="carousel-indicators" style="bottom:14px;">
            @foreach($gambarList as $i => $img)
            <button type="button" data-bs-target="#kgCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i===0?'active':'' }}"></button>
            @endforeach
          </div>
          @endif
        </div>
        @else
        <img src="{{ asset('img/courses-1.jpg') }}" class="img-fluid w-100 mb-4"
             style="height:420px;object-fit:cover;border-radius:var(--radius);"
             alt="{{ $kegiatan->nama_kegiatan }}">
        @endif

        {{-- Share --}}
        <div class="p-4 rounded-3" style="background:var(--light);border:1px solid var(--border);">
          <p class="fw-bold mb-3" style="font-size:13px;color:var(--dark);">
            <i class="fa fa-share-alt text-primary me-2"></i>Bagikan Kegiatan Ini
          </p>
          <div class="d-flex gap-2 flex-wrap">
            <a href="https://wa.me/?text={{ urlencode($shareText) }}" target="_blank" class="btn btn-success btn-sm">
              <i class="fab fa-whatsapp me-1"></i>WhatsApp
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" class="btn btn-primary btn-sm">
              <i class="fab fa-facebook me-1"></i>Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareText) }}" target="_blank" class="btn btn-info btn-sm text-white">
              <i class="fab fa-twitter me-1"></i>Twitter
            </a>
            <button class="btn btn-outline-secondary btn-sm" id="copyLinkBtn" onclick="salinLink()">
              <i class="fa fa-link me-1"></i>Salin Link
            </button>
          </div>
          <input type="hidden" id="share-url" value="{{ $shareUrl }}">
        </div>
      </div>

      {{-- Konten --}}
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.25s">
        <span class="badge rounded-pill mb-3 px-3 py-2" style="background:var(--primary-light);color:var(--primary);font-size:12.5px;">
          {{ $kegiatan->tanggal ? \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d M Y') : '-' }}
        </span>

        <h2 class="mb-4" style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,3.5vw,2.5rem);font-weight:700;line-height:1.2;">
          {{ $kegiatan->nama_kegiatan }}
        </h2>

        <p class="mb-4" style="color:var(--text-light);line-height:1.85;">
          {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi.' }}
        </p>

        {{-- Info list --}}
        <div class="p-4 rounded-3 mb-4" style="background:var(--light);border:1px solid var(--border);">
          <div class="d-flex flex-column gap-3">
            <div class="d-flex gap-3 align-items-center">
              <div style="width:36px;height:36px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fa fa-calendar-alt" style="font-size:13px;"></i></div>
              <div>
                <p class="mb-0 fw-bold" style="font-size:13px;">Tanggal</p>
                <p class="mb-0" style="font-size:13px;color:var(--text-light);">{{ $kegiatan->tanggal ? \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') : '-' }}</p>
              </div>
            </div>
            @if($totalDisalurkan > 0)
            <div class="d-flex gap-3 align-items-center">
              <div style="width:36px;height:36px;border-radius:10px;background:#e6f9f2;color:#0a7a4e;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fa fa-hand-holding-usd" style="font-size:13px;"></i></div>
              <div>
                <p class="mb-0 fw-bold" style="font-size:13px;">Dana Disalurkan</p>
                <p class="mb-0 fw-bold" style="font-size:13px;color:#0a7a4e;">Rp {{ number_format($totalDisalurkan,0,',','.') }}</p>
              </div>
            </div>
            @endif
            <div class="d-flex gap-3 align-items-center">
              <div style="width:36px;height:36px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fa fa-check-circle" style="font-size:13px;"></i></div>
              <div>
                <p class="mb-0 fw-bold" style="font-size:13px;">Status</p>
                <span class="badge rounded-pill" style="{{ $kegiatan->tanggal >= now()->toDateString() ? 'background:#e6f9f2;color:#0a7a4e;' : 'background:var(--light-2);color:var(--text-muted);' }}font-size:11.5px;">
                  {{ $kegiatan->tanggal >= now()->toDateString() ? 'Sedang Berjalan' : 'Selesai' }}
                </span>
              </div>
            </div>
          </div>
        </div>

        @if($totalDisalurkan > 0)
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-1" style="font-size:12.5px;">
            <span style="color:var(--text-muted);">Dana Tersalurkan</span>
            <span class="fw-bold" style="color:#0a7a4e;">Rp {{ number_format($totalDisalurkan,0,',','.') }}</span>
          </div>
          <div class="rounded-pill overflow-hidden" style="height:6px;background:var(--light-2);">
            <div class="rounded-pill" style="height:100%;width:100%;background:linear-gradient(90deg,var(--primary),#0a7a4e);"></div>
          </div>
          <p class="mt-1 mb-0" style="font-size:11.5px;color:var(--text-muted);">Dana dari donatur telah disalurkan untuk program ini</p>
        </div>
        @endif

        <div class="d-flex gap-3 flex-wrap">
          <a href="{{ url('/donate') }}" class="btn btn-primary py-3 px-4 d-inline-flex align-items-center justify-content-center gap-2">
            <i class="fa fa-heart" style="font-size:12px;"></i> Donasi Sekarang
          </a>
          <a href="https://wa.me/?text={{ urlencode($shareText) }}" target="_blank" class="btn btn-success py-3 px-4 d-inline-flex align-items-center justify-content-center gap-2">
            <i class="fab fa-whatsapp"></i>Share
          </a>
          <a href="{{ url('/causes') }}" class="btn btn-outline-primary py-3 px-4 d-inline-flex align-items-center justify-content-center">← Kembali</a>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
function salinLink() {
  navigator.clipboard.writeText(document.getElementById('share-url').value).then(() => {
    const btn = document.getElementById('copyLinkBtn');
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fa fa-check me-1"></i>Tersalin!';
    btn.style.background = 'var(--primary)'; btn.style.color = '#fff'; btn.style.borderColor = 'var(--primary)';
    setTimeout(() => { btn.innerHTML = orig; btn.style = ''; }, 2000);
  });
}
</script>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
