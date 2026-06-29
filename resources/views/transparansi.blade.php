@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Transparansi Dana', 'crumbs' => [['Transparansi', '#']]])

<section class="section-gap">
  <div class="container">

    {{-- Summary cards --}}
    <div class="row g-4 mb-5">
      @foreach([
        ['green','fa-donate','Total Donasi Masuk','Rp '.number_format($transparansi['totalMasuk'],0,',','.'),'Donasi yang telah diverifikasi'],
        ['amber','fa-hand-holding-heart','Total Tersalurkan','Rp '.number_format($transparansi['totalKeluar'],0,',','.'),'Dana yang telah disalurkan'],
        ['teal','fa-piggy-bank','Saldo Tersedia','Rp '.number_format($transparansi['saldo'],0,',','.'),'Siap disalurkan untuk program'],
        ['blue','fa-users','Total Donatur',number_format($transparansi['totalDonatur'],0,',','.'),'Donatur yang berpartisipasi'],
      ] as [$c,$icon,$label,$val,$sub])
      <div class="col-lg-3 col-md-6 wow fadeInUp">
        <div class="transp-card {{ $c }}">
          <div class="tc-icon"><i class="fa {{ $icon }}"></i></div>
          <h3>{{ $val }}</h3>
          <p>{{ $label }}</p>
          <small style="color:var(--text-muted);font-size:11.5px;">{{ $sub }}</small>
        </div>
      </div>
      @endforeach
    </div>

    @if($chartData->count() > 0)
    <div class="bg-white rounded-4 p-4 p-md-5 mb-5 shadow-soft border wow fadeInUp" style="border-color:var(--border)!important;">
      <h6 class="fw-bold mb-4" style="font-size:14px;color:var(--dark);">
        <i class="fa fa-chart-bar text-primary me-2"></i>Tren Donasi 6 Bulan Terakhir
      </h6>
      <canvas id="donasiChart" height="75"></canvas>
    </div>
    @endif

    {{-- Table --}}
    <div class="wow fadeInUp">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="fw-bold mb-0" style="font-size:14px;color:var(--dark);">
          <i class="fa fa-list text-primary me-2"></i>Riwayat Donasi Publik
        </h6>
        <a href="{{ route('cek.status') }}" class="btn btn-outline-primary btn-sm px-3">
          <i class="fa fa-search me-1"></i> Cek Status Saya
        </a>
      </div>

      <div class="bg-white rounded-4 overflow-hidden shadow-soft border" style="border-color:var(--border)!important;">
        <div class="table-responsive">
          <table class="table transp-table mb-0">
            <thead>
              <tr>
                <th>Donatur</th><th>Nominal</th><th>Jenis</th><th>Tanggal</th><th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($riwayat as $d)
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:30px;height:30px;border-radius:50%;background:var(--primary-light);color:var(--primary);font-weight:700;font-size:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                      {{ strtoupper(substr($d->nama_donatur??'A',0,1)) }}
                    </div>
                    @php $nm=trim($d->nama_donatur??'Anonim');$kata=explode(' ',$nm);$s=collect($kata)->map(fn($k)=>strlen($k)<=2?$k:substr($k,0,1).str_repeat('*',strlen($k)-2).substr($k,-1))->join(' '); @endphp
                    {{ $s }}
                  </div>
                </td>
                <td class="fw-bold">
                  @if($d->nominal)<span style="color:var(--primary);">Rp {{ number_format($d->nominal,0,',','.') }}</span>
                  @elseif($d->nama_barang)<span style="color:var(--secondary);">{{ $d->nama_barang }}{{ $d->jumlah?' ('.$d->jumlah.')':'' }}</span>
                  @else<span style="color:var(--text-muted);">—</span>@endif
                </td>
                <td><span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary);font-size:11px;font-weight:600;">{{ $d->jenisDonasi->nama_jenis??'Uang' }}</span></td>
                <td style="color:var(--text-muted);font-size:13px;">{{ $d->created_at->format('d M Y') }}</td>
                <td><span class="badge rounded-pill" style="background:#e6f9f2;color:#0a7a4e;font-size:11px;"><i class="fa fa-check me-1"></i>Terverifikasi</span></td>
              </tr>
              @empty
              <tr><td colspan="5" class="text-center py-5" style="color:var(--text-muted);">Belum ada riwayat donasi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($riwayat->hasPages())
        <div class="d-flex justify-content-center p-4">{{ $riwayat->links() }}</div>
        @endif
      </div>
    </div>

    {{-- CTA --}}
    <div class="text-center mt-5 pt-4 wow fadeInUp">
      <p style="color:var(--text-light);font-size:15px;" class="mb-4">
        Bergabunglah bersama <strong>{{ number_format($transparansi['totalDonatur'],0,',','.') }}</strong> donatur kami
      </p>
      <a href="{{ url('/donate') }}" class="btn btn-primary btn-lg py-3 px-5">
        <i class="fa fa-heart" style="font-size:12px;"></i> Donasi Sekarang
      </a>
    </div>
  </div>
</section>

@if($chartData->count() > 0)
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('donasiChart').getContext('2d'), {
  type: 'bar',
  data: {
    labels: {!! \Illuminate\Support\Js::from($chartData->pluck('bulan')->map(fn($b)=>\Carbon\Carbon::createFromFormat('Y-m',$b)->format('M Y'))) !!},
    datasets: [{
      label: 'Total Donasi',
      data: [{{ $chartData->pluck('total')->join(',') }}],
      backgroundColor: 'rgba(1,179,170,.12)',
      borderColor: 'rgba(1,179,170,.7)',
      borderWidth: 2,
      borderRadius: 8,
      borderSkipped: false,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { ticks: { callback: v => 'Rp '+(v/1e6).toFixed(1)+'jt', font:{size:12} }, grid: { color: 'rgba(0,0,0,.04)' } },
      x: { grid: { display: false }, ticks: { font:{size:12} } }
    }
  }
});
</script>
@endif

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
