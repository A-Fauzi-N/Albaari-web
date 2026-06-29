@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Dashboard Donatur', 'crumbs' => [['Dashboard', '#']]])

<section class="section-gap">
  <div class="container">

    {{-- Welcome bar --}}
    <div class="dash-welcome mb-5 wow fadeInUp">
      <div class="row align-items-center position-relative" style="z-index:1;">
        <div class="col-md-8">
          <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--primary);color:white;font-weight:700;font-size:20px;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:3px solid rgba(255,255,255,.2);">
              {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <div>
              <h4 class="fw-bold mb-0" style="color:white;">Halo, {{ $user->name }} 👋</h4>
              <p class="mb-0" style="color:rgba(255,255,255,.6);font-size:13.5px;">Terima kasih telah menjadi bagian dari {{ $setting->nama_organisasi }}</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
          <div class="d-flex gap-2 justify-content-md-end">
            <a href="{{ route('donatur.profile') }}" class="btn btn-outline-light btn-sm px-3">
              <i class="fa fa-user me-1"></i>Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-sm px-3" style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.8);border:1px solid rgba(255,255,255,.2);">
                <i class="fa fa-sign-out-alt me-1"></i>Logout
              </button>
            </form>
            <a href="{{ route('donate.index') }}" class="btn btn-primary btn-sm px-3">
              <i class="fa fa-heart me-1"></i>Donasi
            </a>
          </div>
        </div>
      </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success mb-4"><i class="fa fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    {{-- Stat cards --}}
    <div class="row g-4 mb-5">
      <div class="col-md-4 wow fadeInUp" data-wow-delay="0.05s">
        <div class="dash-stat">
          <div class="ds-icon" style="background:var(--primary-light);color:var(--primary);">
            <i class="fa fa-list"></i>
          </div>
          <div class="ds-num" style="color:var(--primary);">{{ $totalDonasi }}</div>
          <p class="ds-label">Total Donasi</p>
        </div>
      </div>
      <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
        <div class="dash-stat">
          <div class="ds-icon" style="background:#e6f9f2;color:#0daa6e;">
            <i class="fa fa-check-circle"></i>
          </div>
          <div class="ds-num" style="color:#0daa6e;font-size:1.4rem;">Rp {{ number_format($totalNominal,0,',','.') }}</div>
          <p class="ds-label">Total Terverifikasi</p>
        </div>
      </div>
      <div class="col-md-4 wow fadeInUp" data-wow-delay="0.15s">
        <div class="dash-stat">
          <div class="ds-icon" style="background:#fffbeb;color:#d97706;">
            <i class="fa fa-clock"></i>
          </div>
          <div class="ds-num" style="color:#d97706;">{{ $pending }}</div>
          <p class="ds-label">Menunggu Verifikasi</p>
        </div>
      </div>
    </div>

    {{-- Riwayat --}}
    <div class="wow fadeInUp">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Riwayat Donasi Saya</h5>
        <a href="{{ route('donate.index') }}" class="btn btn-primary btn-sm px-4">
          <i class="fa fa-plus me-1"></i>Donasi Lagi
        </a>
      </div>

      <div class="bg-white rounded-4 overflow-hidden shadow-soft border" style="border-color:var(--border)!important;">
        <div class="table-responsive">
          <table class="table transp-table mb-0">
            <thead>
              <tr>
                <th>Jenis</th><th>Kegiatan</th><th>Nominal / Barang</th><th>Tanggal</th><th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($riwayat as $d)
              <tr>
                <td>
                  <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary);font-size:11.5px;font-weight:600;">
                    {{ $d->jenisDonasi->nama_jenis ?? '-' }}
                  </span>
                </td>
                <td style="color:var(--text-light);font-size:13px;">{{ $d->kegiatan->nama_kegiatan ?? 'Umum' }}</td>
                <td class="fw-bold">
                  @if($d->nominal)
                    <span style="color:var(--primary);">Rp {{ number_format($d->nominal,0,',','.') }}</span>
                  @elseif($d->nama_barang)
                    <span style="color:var(--secondary);">{{ $d->nama_barang }}{{ $d->jumlah?' ('.$d->jumlah.')':'' }}</span>
                  @else
                    <span style="color:var(--text-muted);">—</span>
                  @endif
                </td>
                <td style="color:var(--text-muted);font-size:13px;">{{ $d->created_at->format('d M Y') }}</td>
                <td>
                  @if($d->status === 'valid')
                    <span class="badge rounded-pill" style="background:#e6f9f2;color:#0a7a4e;font-size:11.5px;"><i class="fa fa-check me-1"></i>Terverifikasi</span>
                  @elseif($d->status === 'pending')
                    <span class="badge rounded-pill" style="background:#fffbeb;color:#92400e;font-size:11.5px;"><i class="fa fa-clock me-1"></i>Menunggu</span>
                  @else
                    <span class="badge rounded-pill" style="background:#fef0ee;color:#b91c1c;font-size:11.5px;"><i class="fa fa-times me-1"></i>Ditolak</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center py-5" style="color:var(--text-muted);">
                  <i class="fa fa-inbox fa-2x mb-3 d-block" style="opacity:.3;"></i>
                  Belum ada riwayat donasi.
                  <div class="mt-3"><a href="{{ route('donate.index') }}" class="btn btn-primary btn-sm px-4">Donasi Pertama</a></div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($riwayat->hasPages())
        <div class="d-flex justify-content-center p-4">{{ $riwayat->links() }}</div>
        @endif
      </div>
    </div>

  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
