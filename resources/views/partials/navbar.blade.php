@php $setting = $setting ?? \App\Models\PengaturanSitus::getSetting(); @endphp

<div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">

    {{-- Top Bar --}}
    <div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
        <div class="col-lg-6 px-5 text-start d-flex align-items-center gap-4">
            @if ($setting->alamat)
                <small><i class="fa fa-map-marker-alt me-2 text-primary" style="font-size:11px;"></i>{{ $setting->alamat }}</small>
            @endif
            @if ($setting->email)
                <small><i class="fa fa-envelope me-2 text-primary" style="font-size:11px;"></i>{{ $setting->email }}</small>
            @endif
        </div>
        <div class="col-lg-6 px-5 text-end d-flex align-items-center justify-content-end gap-3">
            <small style="color:rgba(255,255,255,0.3);font-size:11px;letter-spacing:.5px;text-transform:uppercase;">Ikuti kami</small>
            @if ($setting->facebook)
                <a href="{{ $setting->facebook }}" target="_blank" style="color:rgba(255,255,255,.45);font-size:13px;" class="d-flex"><i class="fab fa-facebook-f"></i></a>
            @endif
            @if ($setting->instagram)
                <a href="{{ $setting->instagram }}" target="_blank" style="color:rgba(255,255,255,.45);font-size:13px;" class="d-flex"><i class="fab fa-instagram"></i></a>
            @endif
            @if ($setting->youtube)
                <a href="{{ $setting->youtube }}" target="_blank" style="color:rgba(255,255,255,.45);font-size:13px;" class="d-flex"><i class="fab fa-youtube"></i></a>
            @endif
            @if ($setting->twitter)
                <a href="{{ $setting->twitter }}" target="_blank" style="color:rgba(255,255,255,.45);font-size:13px;" class="d-flex"><i class="fab fa-twitter"></i></a>
            @endif
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark py-lg-0 px-lg-4">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="navbar-brand ms-4 ms-lg-0">
            @if ($setting->logo)
                <img src="{{ asset('storage/' . $setting->logo) }}" alt="{{ $setting->nama_organisasi }}" style="height:38px;">
            @else
                <h1 class="fw-bold m-0" style="font-size:1.55rem;">
                    <span class="logo-albaari">{{ explode(' ', $setting->nama_organisasi)[0] }}</span><span class="logo-foundation"> {{ implode(' ', array_slice(explode(' ', $setting->nama_organisasi), 1)) ?: 'Foundation' }}</span>
                </h1>
            @endif
        </a>

        {{-- Mobile Toggle --}}
        <button type="button" class="navbar-toggler me-4 border-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">

                <a href="{{ url('/') }}" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ url('/about') }}" class="nav-item nav-link {{ request()->is('about') ? 'active' : '' }}">Tentang</a>
                <a href="{{ url('/causes') }}" class="nav-item nav-link {{ request()->is('causes') ? 'active' : '' }}">Kegiatan</a>
                <a href="{{ url('/service') }}" class="nav-item nav-link {{ request()->is('service') ? 'active' : '' }}">Program</a>

                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('team') || request()->is('testimonial') || request()->is('transparansi') || request()->is('cek-status') ? 'active' : '' }}" data-bs-toggle="dropdown">
                        Lainnya
                    </a>
                    <div class="dropdown-menu m-0">
                        <a href="{{ url('/team') }}" class="dropdown-item {{ request()->is('team') ? 'active' : '' }}">
                            <i class="fa fa-users me-2 text-primary" style="font-size:12px;"></i>Tim Kami
                        </a>
                        <a href="{{ url('/testimonial') }}" class="dropdown-item {{ request()->is('testimonial') ? 'active' : '' }}">
                            <i class="fa fa-comment-dots me-2 text-primary" style="font-size:12px;"></i>Testimoni
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('transparansi') }}" class="dropdown-item {{ request()->is('transparansi') ? 'active' : '' }}">
                            <i class="fa fa-chart-bar me-2 text-primary" style="font-size:12px;"></i>Transparansi Dana
                        </a>
                        <a href="{{ route('cek.status') }}" class="dropdown-item {{ request()->is('cek-status') ? 'active' : '' }}">
                            <i class="fa fa-search me-2 text-primary" style="font-size:12px;"></i>Cek Status Donasi
                        </a>
                    </div>
                </div>

                <a href="{{ url('/contact') }}" class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Kontak</a>
            </div>

            {{-- CTA --}}
            <div class="d-none d-lg-flex ms-2 me-2 gap-2 align-items-center">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-light py-2 px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size:13px;">
                            <i class="fa fa-user-circle me-1"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('donatur.dashboard') }}"><i class="fa fa-th-large me-2 text-primary"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('donatur.profile') }}"><i class="fa fa-user me-2 text-primary"></i>Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="fa fa-sign-out-alt me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-outline-light py-2 px-3" href="{{ route('login') }}" style="font-size:13px;">
                        <i class="fa fa-sign-in-alt me-1"></i> Masuk
                    </a>
                @endauth

                <a class="btn btn-primary py-2 px-4 d-inline-flex align-items-center justify-content-center gap-2" href="{{ url('/donate') }}" style="font-size:13px;">
                    <i class="fa fa-heart" style="font-size:10px;"></i>
                    Donasi Sekarang
                </a>
            </div>
        </div>
    </nav>
</div>
