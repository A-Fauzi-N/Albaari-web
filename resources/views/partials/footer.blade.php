@php $setting = $setting ?? \App\Models\PengaturanSitus::getSetting(); @endphp

<footer class="footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">

            {{-- Brand --}}
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    @if($setting->logo)
                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="{{ $setting->nama_organisasi }}" style="height:42px;">
                    @else
                        <h2 class="fw-bold m-0">
                            <span class="logo-albaari">{{ explode(' ', $setting->nama_organisasi)[0] }}</span><span class="logo-foundation"> {{ implode(' ', array_slice(explode(' ', $setting->nama_organisasi), 1)) ?: 'Foundation' }}</span>
                        </h2>
                    @endif
                </div>
                <p class="footer-desc mb-4 mt-3">
                    {{ $setting->deskripsi ?: 'Lembaga sosial yang bergerak di bidang kemanusiaan, pendidikan, dan pemberdayaan masyarakat untuk menciptakan perubahan nyata.' }}
                </p>
                <div class="footer-social">
                    @if($setting->facebook)<a href="{{ $setting->facebook }}" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                    @if($setting->instagram)<a href="{{ $setting->instagram }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                    @if($setting->youtube)<a href="{{ $setting->youtube }}" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>@endif
                    @if($setting->twitter)<a href="{{ $setting->twitter }}" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>@endif
                </div>
            </div>

            {{-- Kontak --}}
            <div class="col-lg-2 col-md-6">
                <p class="footer-heading">Kontak</p>
                @if($setting->alamat)
                <p class="footer-desc" style="font-size:13.5px;">
                    <i class="fa fa-map-marker-alt me-2 text-primary" style="font-size:11px;"></i>{{ $setting->alamat }}
                </p>
                @endif
                @if($setting->telepon)
                <p class="footer-desc" style="font-size:13.5px;margin-top:10px;">
                    <i class="fa fa-phone-alt me-2 text-primary" style="font-size:11px;"></i>{{ $setting->telepon }}
                </p>
                @endif
                @if($setting->email)
                <p class="footer-desc" style="font-size:13.5px;margin-top:10px;">
                    <i class="fa fa-envelope me-2 text-primary" style="font-size:11px;"></i>{{ $setting->email }}
                </p>
                @endif
            </div>

            {{-- Quick Links --}}
            <div class="col-lg-2 col-md-6">
                <p class="footer-heading">Navigasi</p>
                <a class="btn btn-link" href="{{ url('/') }}">Beranda</a>
                <a class="btn btn-link" href="{{ url('/about') }}">Tentang Kami</a>
                <a class="btn btn-link" href="{{ url('/causes') }}">Kegiatan</a>
                <a class="btn btn-link" href="{{ url('/service') }}">Program</a>
                <a class="btn btn-link" href="{{ url('/donate') }}">Donasi</a>
                <a class="btn btn-link" href="{{ url('/contact') }}">Kontak</a>
                <a class="btn btn-link" href="{{ route('transparansi') }}">Transparansi Dana</a>
                <a class="btn btn-link" href="{{ route('cek.status') }}">Cek Status Donasi</a>
            </div>

            {{-- Newsletter --}}
            <div class="col-lg-4 col-md-6">
                <p class="footer-heading">Newsletter</p>
                <p class="footer-desc mb-3">Dapatkan informasi terbaru tentang program dan kegiatan kami langsung di inbox Anda.</p>
                <div class="footer-newsletter d-flex">
                    <input type="email" placeholder="Alamat email Anda...">
                    <button class="btn btn-primary px-3" type="button" style="border-radius:0 8px 8px 0;">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </div>
                <p style="font-size:11.5px;color:rgba(255,255,255,.25);margin-top:10px;">
                    <i class="fa fa-lock me-1"></i>Privasi Anda terjaga. Tidak ada spam.
                </p>

                {{-- Trust badges --}}
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 14px;display:flex;align-items:center;gap:7px;">
                        <i class="fa fa-shield-alt text-primary" style="font-size:13px;"></i>
                        <span style="color:rgba(255,255,255,.45);font-size:12px;font-weight:500;">QRIS Terverifikasi</span>
                    </div>
                    <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 14px;display:flex;align-items:center;gap:7px;">
                        <i class="fa fa-chart-bar text-primary" style="font-size:13px;"></i>
                        <span style="color:rgba(255,255,255,.45);font-size:12px;font-weight:500;">Transparan</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Footer Bottom --}}
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    &copy; {{ date('Y') }} <a href="{{ url('/') }}">{{ $setting->nama_organisasi }}</a>. Semua hak dilindungi.
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <a href="{{ url('/') }}">Beranda</a>
                    <span class="mx-2" style="color:rgba(255,255,255,.15);">•</span>
                    <a href="{{ url('/about') }}">Tentang</a>
                    <span class="mx-2" style="color:rgba(255,255,255,.15);">•</span>
                    <a href="{{ route('transparansi') }}">Transparansi</a>
                    <span class="mx-2" style="color:rgba(255,255,255,.15);">•</span>
                    <a href="{{ url('/contact') }}">Kontak</a>
                </div>
            </div>
        </div>
    </div>
</footer>
