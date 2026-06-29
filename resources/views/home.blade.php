@extends('layouts.app')

@section('content')

{{-- Spinner --}}
<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" role="status"></div>
</div>

{{-- ═══ HERO ══════════════════════════════════════════════════════════════ --}}
<section class="home-hero">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">

            {{-- Left --}}
            <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.05s">
                <div class="hero-eyebrow">{{ $setting->nama_organisasi }}</div>

                <h1 class="hero-headline">
                    Membangun Kebaikan<br>
                    Bersama, Menciptakan<br>
                    <span class="accent">Perubahan</span> yang
                    <span class="accent-amber">Nyata</span>
                </h1>

                <p class="hero-sub">
                    {{ $setting->deskripsi ?? 'Lembaga sosial yang bergerak di bidang kemanusiaan, pendidikan, dan pemberdayaan masyarakat untuk menciptakan dampak berkelanjutan.' }}
                </p>

                <div class="hero-cta">
                    <a href="{{ url('/donate') }}" class="btn btn-primary py-3 px-5 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa fa-heart" style="font-size:12px;"></i>
                        Donasi Sekarang
                    </a>
                    <a href="{{ url('/causes') }}" class="btn btn-outline-light py-3 px-5 d-inline-flex align-items-center justify-content-center">
                        Lihat Kegiatan
                    </a>
                </div>

                <div class="hero-trust-bar">
                    <span style="font-size:11px;color:rgba(255,255,255,.25);letter-spacing:.8px;text-transform:uppercase;">Terpercaya</span>
                    <div class="hero-trust-item"><i class="fa fa-shield-alt"></i>QRIS Terverifikasi</div>
                    <div class="hero-trust-item"><i class="fa fa-chart-bar"></i>Laporan Transparan</div>
                    <div class="hero-trust-item" style="--icon-color:#0daa6e;"><i class="fa fa-check-circle" style="color:#0daa6e;"></i>Dana Tersalurkan</div>
                </div>
            </div>

            {{-- Right: stat cards --}}
            <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.2s">
                <div class="hero-stats-col">

                    <div class="hero-stat-card">
                        <div class="hsc-icon"><i class="fa fa-users"></i></div>
                        <div class="hsc-num">{{ $statPenerima }}<span>+</span></div>
                        <p class="hsc-label">Penerima Manfaat</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="hero-stat-card">
                                <div class="hsc-icon"><i class="fa fa-calendar-check"></i></div>
                                <div class="hsc-num">{{ $statProgram }}<span>+</span></div>
                                <p class="hsc-label">Kegiatan</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat-card">
                                <div class="hsc-icon"><i class="fa fa-hands-helping"></i></div>
                                <div class="hsc-num">{{ $statRelawan }}<span>+</span></div>
                                <p class="hsc-label">Relawan Aktif</p>
                            </div>
                        </div>
                    </div>

                    <div class="hero-stat-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="hsc-label mb-1">Total Dana Tersalurkan</p>
                                <div class="hsc-num" style="font-size:1.65rem;">
                                    Rp {{ number_format($transparansi['totalKeluar'] ?? 0, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="hsc-icon" style="font-size:24px;margin:0;"><i class="fa fa-donate"></i></div>
                        </div>
                        <div class="mt-3" style="height:3px;background:rgba(255,255,255,.07);border-radius:3px;overflow:hidden;">
                            @php
                                $pct = ($transparansi['totalMasuk'] ?? 0) > 0
                                     ? min(100, round($transparansi['totalKeluar'] / $transparansi['totalMasuk'] * 100))
                                     : 0;
                            @endphp
                            <div style="height:100%;width:{{ $pct }}%;background:var(--primary);border-radius:3px;transition:width 1.4s ease;"></div>
                        </div>
                        <p class="hsc-label mt-2">{{ $pct }}% dari total donasi telah tersalurkan</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="hero-scroll-hint">
        <span>Scroll</span>
        <i class="fa fa-chevron-down"></i>
    </div>
</section>

{{-- ═══ TENTANG ══════════════════════════════════════════════════════════ --}}
<section style="padding: 96px 0;">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative" style="min-height:400px;">
                    <img class="position-absolute w-100 h-100 pt-5 pe-5" src="{{ asset('img/about-1.jpg') }}" alt="" style="object-fit:cover;border-radius:16px;">
                    <img class="position-absolute top-0 end-0" src="{{ asset('img/about-2.jpg') }}" alt=""
                         style="width:185px;height:185px;object-fit:cover;border:6px solid white;border-radius:12px;box-shadow:0 16px 48px rgba(0,0,0,.15);">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.25s">
                <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Tentang Kami</div>
                <h2 class="display-6 mb-4">{{ $setting->nama_organisasi }}</h2>
                <div class="about-highlight-box mb-4">
                    <p class="mb-0">{{ $setting->deskripsi ?? 'Lembaga sosial yang bergerak di bidang kemanusiaan, pendidikan, dan pemberdayaan masyarakat.' }}</p>
                </div>
                <p class="mb-5" style="color:var(--text-light);">{{ $setting->visi ?? 'Menjadi lembaga sosial terpercaya yang berkontribusi nyata bagi kesejahteraan masyarakat.' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a class="btn btn-primary py-3 px-5 d-inline-flex align-items-center justify-content-center gap-2" href="{{ url('/about') }}">
                        Pelajari Lebih Lanjut
                        <i class="fa fa-arrow-right" style="font-size:11px;"></i>
                    </a>
                    <a class="btn btn-outline-primary py-3 px-5 d-inline-flex align-items-center justify-content-center" href="{{ url('/contact') }}">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ TRANSPARANSI ═══════════════════════════════════════════════════ --}}
<section style="padding:80px 0;background:linear-gradient(160deg,var(--light) 0%,var(--light-2) 100%);">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:520px;">
            <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Transparansi</div>
            <h2 class="display-6 mb-3">Laporan Dana Real-Time</h2>
            <p style="color:var(--text-light);">Kami berkomitmen terbuka. Berikut rekap dana yang masuk dan tersalurkan.</p>
        </div>

        <div class="row g-4 justify-content-center mb-5">
            @foreach([
                ['fa-donate','text-success','#22c55e','Total Donasi Masuk', 'Rp '.number_format($transparansi['totalMasuk'],0,',','.')],
                ['fa-hand-holding-heart','text-warning','var(--secondary)','Total Tersalurkan','Rp '.number_format($transparansi['totalKeluar'],0,',','.')],
                ['fa-piggy-bank','text-primary','var(--primary)','Saldo Tersedia','Rp '.number_format($transparansi['saldo'],0,',','.')],
                ['fa-users','text-info','#3b82f6','Total Donatur',number_format($transparansi['totalDonatur'],0,',','.')],
            ] as [$icon,$cls,$clr,$lbl,$val])
            <div class="col-lg-3 col-md-6 wow fadeInUp">
                <div class="bg-white rounded-3 p-4 text-center h-100" style="border-top:3px solid {{ $clr }};box-shadow:0 4px 20px rgba(0,0,0,.06);transition:all .3s ease;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 12px 36px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,.06)'">
                    <div style="width:52px;height:52px;border-radius:14px;background:{{ $clr }}18;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        <i class="fa {{ $icon }} {{ $cls }}" style="font-size:20px;"></i>
                    </div>
                    <h3 class="fw-bold {{ $cls }} mb-1" style="font-family:var(--font-display);font-size:1.55rem;letter-spacing:-.02em;">{{ $val }}</h3>
                    <p style="color:var(--text-muted);font-size:13px;margin:0;font-weight:500;">{{ $lbl }}</p>
                </div>
            </div>
            @endforeach
        </div>

        @if($donaturTerbaru->count() > 0)
        <div class="row justify-content-center wow fadeInUp">
            <div class="col-lg-8">
                <div class="bg-white rounded-3 p-4" style="box-shadow:0 4px 24px rgba(0,0,0,.07);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0" style="font-family:var(--font-body);">
                            <i class="fa fa-heart text-danger me-2" style="font-size:13px;"></i>Donatur Terbaru
                        </h6>
                        <a href="{{ route('transparansi') }}" class="btn btn-outline-primary btn-sm">Lihat Semua →</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm mb-0">
                            @foreach($donaturTerbaru as $d)
                            <tr style="border-bottom:1px solid var(--border);">
                                <td style="padding:10px 0;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;">
                                            {{ strtoupper(substr($d->nama_donatur ?? 'A', 0, 1)) }}
                                        </div>
                                        @php
                                            $nm = $d->nama_donatur ?? 'Anonim';
                                            $kata = explode(' ', trim($nm));
                                            $sensor = collect($kata)->map(function($k) {
                                                if (strlen($k) <= 2) return $k;
                                                return substr($k, 0, 1) . str_repeat('*', strlen($k) - 2) . substr($k, -1);
                                            })->join(' ');
                                        @endphp
                                        <span style="font-size:13.5px;font-weight:500;">{{ $sensor }}</span>
                                    </div>
                                </td>
                                <td style="padding:10px 0;" class="text-end">
                                    <span style="color:#22c55e;font-weight:700;font-size:13.5px;">Rp {{ number_format($d->nominal, 0, ',', '.') }}</span>
                                </td>
                                <td style="padding:10px 0;" class="text-end">
                                    <span style="color:var(--text-muted);font-size:12px;">{{ $d->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- ═══ DONASI CEPAT ═══════════════════════════════════════════════════ --}}
<section style="padding:96px 0;">
    <div class="container">
        <div class="row g-5 align-items-center">

            {{-- Nominal picker --}}
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Donasi Sekarang</div>
                <h2 class="display-6 mb-3">Pilih Nominal Donasi</h2>
                <p style="color:var(--text-light);margin-bottom:28px;">Setiap rupiah yang Anda berikan langsung tersalurkan untuk program sosial kami.</p>

                <div class="row g-2 mb-4" id="nominal-presets">
                    @foreach([25000, 50000, 100000, 250000, 500000, 1000000] as $nom)
                    <div class="col-4">
                        <button class="btn btn-outline-primary w-100 py-3 nominal-btn"
                                data-value="{{ $nom }}"
                                onclick="pilihNominal({{ $nom }}, this)"
                                style="border-radius:10px;font-size:13px;font-weight:600;">
                            Rp {{ number_format($nom, 0, ',', '.') }}
                        </button>
                    </div>
                    @endforeach
                </div>

                <div class="input-group mb-4">
                    <span class="input-group-text fw-bold" style="color:var(--primary);background:var(--light);border-color:var(--border);border-radius:10px 0 0 10px;">Rp</span>
                    <input type="number" class="form-control" id="nominal-custom"
                           placeholder="Atau masukkan nominal lain..." min="10000"
                           style="border-radius:0 10px 10px 0;font-size:14px;">
                </div>

                <a href="{{ url('/donate/uang') }}" id="btn-donasi-quick"
                   class="btn btn-primary btn-lg w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="border-radius:12px;font-size:15px;">
                    <i class="fa fa-heart" style="font-size:11px;"></i>
                    Donasi Sekarang
                </a>
                <p style="color:var(--text-muted);font-size:12px;text-align:center;margin-top:12px;">
                    <i class="fa fa-shield-alt me-1" style="color:var(--primary);"></i>Aman & Transparan — setiap donasi dicatat dan diverifikasi
                </p>
            </div>

            {{-- Steps --}}
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.25s">
                <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Cara Berdonasi</div>
                <h2 class="display-6 mb-4">Mudah dalam 3 Langkah</h2>

                @foreach([
                    ['1','Isi Data & Nominal','Lengkapi nama, nomor HP, dan pilih nominal donasi yang ingin Anda berikan.'],
                    ['2','Scan QR & Transfer','Scan QR QRIS kami dan selesaikan pembayaran via e-wallet atau mobile banking.'],
                    ['3','Upload Bukti Transfer','Upload screenshot bukti transfer agar donasi Anda segera diverifikasi tim kami.'],
                ] as $step)
                <div class="d-flex gap-4 mb-4 align-items-start">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:46px;height:46px;background:var(--primary);border-radius:12px;font-size:1rem;font-family:var(--font-display);">
                        {{ $step[0] }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="font-size:15px;">{{ $step[1] }}</h6>
                        <p style="color:var(--text-light);font-size:14px;margin:0;line-height:1.65;">{{ $step[2] }}</p>
                    </div>
                </div>
                @endforeach

                <div class="d-flex gap-2 flex-wrap mt-5">
                    <a href="{{ url('/donate/uang') }}" class="btn btn-primary py-2 px-4">Donasi Uang</a>
                    <a href="{{ url('/donate/barang') }}" class="btn btn-outline-primary py-2 px-4">Donasi Barang</a>
                    <a href="{{ url('/donate/plp') }}" class="btn btn-outline-secondary py-2 px-4" style="border-color:var(--border);color:var(--text-light);">Jadi Relawan</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ KEGIATAN ════════════════════════════════════════════════════════ --}}
<section style="padding:80px 0;background:var(--light);">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:480px;">
            <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Kegiatan Kami</div>
            <h2 class="display-6">Program Sosial yang Sedang Berjalan</h2>
        </div>
        <div class="row g-4 justify-content-center">
            @forelse($kegiatan as $item)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                {{-- Seluruh card adalah link ke detail --}}
                <a href="{{ url('/kegiatan/' . $item->id) }}" class="text-decoration-none d-block h-100">
                    <div class="causes-item d-flex flex-column h-100" style="cursor:pointer;transition:var(--transition);">
                        <div style="padding:24px 24px 0;">
                            <div class="d-inline-block text-white rounded-pill mb-3" style="background:var(--primary);font-size:11px;font-weight:700;letter-spacing:.5px;padding:4px 14px;">
                                {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : '-' }}
                            </div>
                            <h5 class="mb-2" style="font-size:1.05rem;line-height:1.4;color:var(--dark);">{{ $item->nama_kegiatan }}</h5>
                            <p style="color:var(--text-light);font-size:13.5px;line-height:1.65;">{{ Str::limit($item->deskripsi, 95) }}</p>
                        </div>
                        <div class="position-relative mt-auto" style="overflow:hidden;border-radius:0 0 16px 16px;">
                            @php $img = is_array($item->gambar) ? ($item->gambar[0] ?? null) : ($item->gambar ?: null); @endphp
                            <img class="w-100" style="height:200px;object-fit:cover;transition:transform .4s ease;"
                                 src="{{ $img ? asset('storage/'.$img) : asset('img/courses-1.jpg') }}"
                                 alt="{{ $item->nama_kegiatan }}">
                            <div class="causes-overlay">
                                <span class="btn btn-outline-light py-2 px-4">
                                    Selengkapnya <i class="fa fa-arrow-right ms-1" style="font-size:11px;"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center"><p style="color:var(--text-muted);">Belum ada kegiatan yang tersedia.</p></div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a class="btn btn-primary py-3 px-5 d-inline-flex align-items-center justify-content-center gap-2" href="{{ url('/causes') }}">
                Lihat Semua Kegiatan
                <i class="fa fa-arrow-right" style="font-size:11px;"></i>
            </a>
        </div>
    </div>
</section>

{{-- ═══ TIM ═════════════════════════════════════════════════════════════ --}}
<section style="padding:96px 0;">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:480px;">
            <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Tim Kami</div>
            <h2 class="display-6">Orang-orang di Balik {{ $setting->nama_organisasi }}</h2>
        </div>
        <div class="row g-4">
            @forelse($tims as $tim)
            <div class="col-lg-3 col-md-6 wow fadeInUp">
                <div class="team-item position-relative">
                    <div style="overflow:hidden;">
                        @if($tim->foto)
                            <img class="w-100" src="{{ asset('storage/' . $tim->foto) }}" alt="{{ $tim->nama }}" style="height:280px;object-fit:cover;">
                        @else
                            <img class="w-100" src="{{ asset('img/team-1.jpg') }}" alt="{{ $tim->nama }}" style="height:280px;object-fit:cover;">
                        @endif
                    </div>
                    <div class="team-text">
                        <h5 class="mb-1">{{ $tim->nama }}</h5>
                        <p class="text-primary mb-2">{{ $tim->jabatan }}</p>
                        <div class="team-social">
                            @if($tim->facebook)<a href="{{ $tim->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($tim->instagram)<a href="{{ $tim->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>@endif
                            @if($tim->linkedin)<a href="{{ $tim->linkedin }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>@endif
                            @if($tim->twitter)<a href="{{ $tim->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center"><p style="color:var(--text-muted);">Belum ada data tim.</p></div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a class="btn btn-outline-primary py-3 px-5 d-inline-flex align-items-center justify-content-center gap-2" href="{{ url('/team') }}">
                Lihat Semua Tim
                <i class="fa fa-arrow-right" style="font-size:11px;"></i>
            </a>
        </div>
    </div>
</section>

{{-- ═══ TESTIMONI ═══════════════════════════════════════════════════════ --}}
<section style="padding:80px 0;background:var(--light);">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" style="max-width:480px;">
            <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Testimoni</div>
            <h2 class="display-6">Apa Kata Mereka?</h2>
        </div>
        <div class="row g-4">
            @forelse($testimonis as $t)
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="bg-white rounded-3 p-4 h-100" style="border:1px solid var(--border);transition:all .3s ease;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 36px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div class="d-flex align-items-center mb-3 gap-3">
                        @if($t->foto)
                            <img src="{{ asset('storage/' . $t->foto) }}" class="rounded-circle flex-shrink-0" style="width:48px;height:48px;object-fit:cover;" alt="{{ $t->nama }}">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:var(--primary-light);color:var(--primary);font-size:18px;font-weight:700;font-family:var(--font-display);">
                                {{ strtoupper(substr($t->nama, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size:14px;">{{ $t->nama }}</h6>
                            <small style="color:var(--text-muted);">{{ $t->jabatan }}</small>
                        </div>
                    </div>
                    <div class="mb-2">
                        @for($i = 0; $i < ($t->rating ?? 5); $i++)
                            <i class="fa fa-star" style="color:var(--secondary);font-size:11px;"></i>
                        @endfor
                    </div>
                    <p style="color:var(--text-light);font-size:14px;margin:0;line-height:1.7;">"{{ $t->isi }}"</p>
                </div>
            </div>
            @empty
            <div class="col-12 text-center" style="color:var(--text-muted);">Belum ada testimoni.</div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ url('/testimonial') }}" class="btn btn-outline-primary py-3 px-5 d-inline-flex align-items-center justify-content-center gap-2">
                Lihat Semua Testimoni
                <i class="fa fa-arrow-right" style="font-size:11px;"></i>
            </a>
        </div>
    </div>
</section>

{{-- ═══ FAQ ════════════════════════════════════════════════════════════ --}}
<section style="padding:96px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5 wow fadeInUp">
                    <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">FAQ</div>
                    <h2 class="display-6">Pertanyaan Umum</h2>
                </div>
                <div class="accordion wow fadeInUp" id="faqAccordion" style="--bs-accordion-border-color:var(--border);">
                    @php
                        $faqs = [
                            ['Apakah donasi saya aman?', 'Ya, semua donasi diproses melalui QRIS yang terverifikasi dan dicatat secara transparan. Setiap donasi dikonfirmasi dan diaudit secara berkala.'],
                            ['Bagaimana cara mengecek status donasi saya?', 'Anda dapat mengecek di halaman <a href="' . url('/cek-status') . '" class="text-primary">Cek Status Donasi</a> dengan memasukkan email atau nama yang digunakan saat berdonasi.'],
                            ['Apakah saya mendapatkan bukti donasi?', 'Ya, setelah donasi diverifikasi, Anda akan mendapatkan konfirmasi. Anda juga bisa menyimpan screenshot bukti transfer sebagai tanda terima.'],
                            ['Berapa minimal donasi yang bisa saya berikan?', 'Minimal donasi uang adalah Rp 10.000. Tidak ada batas maksimal. Untuk donasi barang, silakan hubungi kami terlebih dahulu.'],
                            ['Kemana donasi saya akan disalurkan?', 'Donasi disalurkan untuk program pendidikan, kesehatan, dan kemanusiaan. Pantau penyaluran di halaman <a href="' . url('/transparansi') . '" class="text-primary">Transparansi Dana</a>.'],
                        ];
                    @endphp
                    @foreach($faqs as $i => $faq)
                    <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden" style="border:1px solid var(--border)!important;">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} fw-semibold"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" style="font-size:14.5px;">
                                <i class="fa fa-question-circle text-primary me-2" style="font-size:14px;"></i> {{ $faq[0] }}
                            </button>
                        </h2>
                        <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="font-size:14px;color:var(--text-light);">{!! $faq[1] !!}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ CTA STRIP ═══════════════════════════════════════════════════════ --}}
<section style="padding:80px 0;background:linear-gradient(135deg,var(--dark) 0%,var(--dark-2) 100%);position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 70% 50%,rgba(0,168,157,.1) 0%,transparent 60%);pointer-events:none;"></div>
    <div class="container position-relative text-center wow fadeInUp">
        <div class="d-inline-block rounded-pill bg-secondary text-white py-1 px-3 mb-3">Bergabung Bersama Kami</div>
        <h2 class="display-6 text-white mb-3">Jadilah Bagian dari Perubahan</h2>
        <p style="color:rgba(255,255,255,.55);max-width:520px;margin:0 auto 36px;font-size:15px;line-height:1.75;">
            Setiap kontribusi Anda, sekecil apapun, menciptakan dampak nyata bagi kehidupan mereka yang membutuhkan.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ url('/donate') }}" class="btn btn-primary py-3 px-5 d-inline-flex align-items-center justify-content-center gap-2">
                <i class="fa fa-heart" style="font-size:12px;"></i>
                Donasi Sekarang
            </a>
            <a href="{{ url('/donate/plp') }}" class="btn btn-outline-light py-3 px-5 d-inline-flex align-items-center justify-content-center">
                Jadi Relawan
            </a>
        </div>
    </div>
</section>


<script>
function pilihNominal(val, btn) {
    document.querySelectorAll('.nominal-btn').forEach(b => {
        b.classList.remove('btn-primary'); b.classList.add('btn-outline-primary');
    });
    btn.classList.remove('btn-outline-primary'); btn.classList.add('btn-primary');
    document.getElementById('nominal-custom').value = val;
    document.getElementById('btn-donasi-quick').href = '{{ url('/donate/uang') }}?nominal=' + val;
}
document.getElementById('nominal-custom')?.addEventListener('input', function() {
    document.querySelectorAll('.nominal-btn').forEach(b => {
        b.classList.remove('btn-primary'); b.classList.add('btn-outline-primary');
    });
    if (this.value) document.getElementById('btn-donasi-quick').href = '{{ url('/donate/uang') }}?nominal=' + this.value;
});
document.querySelectorAll('.toggle-detail').forEach(btn => {
    btn.addEventListener('click', function() {
        const target = this.getAttribute('data-target');
        document.querySelectorAll('.detail-box').forEach(d => { if ('detail-' + target !== d.id) d.classList.add('d-none'); });
        const el = document.getElementById('detail-' + target);
        el.classList.toggle('d-none');
        if (!el.classList.contains('d-none')) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
});
</script>

@endsection
