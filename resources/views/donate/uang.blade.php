@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Donasi Uang', 'crumbs' => [['Donasi', url('/donate')], ['Donasi Uang', '#']]])

<section class="section-gap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">

        {{-- ═══ STEP 3: SUKSES ═══ --}}
        @if(session('donasi_sukses'))
        <div class="bg-white rounded-4 p-5 shadow-soft border text-center wow fadeInUp" style="border-color:var(--border)!important;">
          <div class="success-icon-wrap mb-4">
            <div class="success-icon"><i class="fa fa-check"></i></div>
          </div>
          <h4 class="fw-bold mb-2">Terima Kasih! 🙏</h4>
          <p style="color:var(--text-muted);" class="mb-4">Donasi Anda telah diterima dan sedang dalam proses verifikasi oleh tim kami.</p>
          <div class="donate-summary-box w-100 mb-4">
            <div class="donate-summary-row">
              <span class="dslab">Nama Donatur</span>
              <span class="dsval">{{ session('nama_donatur') }}</span>
            </div>
            <div class="donate-summary-row">
              <span class="dslab">Nominal</span>
              <span class="dsval fw-bold" style="color:var(--primary);">Rp {{ number_format(session('nominal_donasi',0),0,',','.') }}</span>
            </div>
            <div class="donate-summary-row">
              <span class="dslab">Status</span>
              <span class="badge rounded-pill" style="background:#fffbeb;color:#92400e;font-size:12px;"><i class="fa fa-clock me-1"></i>Menunggu Verifikasi</span>
            </div>
          </div>
          <div class="d-flex gap-3 flex-wrap justify-content-center">
            <a href="{{ url('/') }}" class="btn btn-primary px-4"><i class="fa fa-home"></i> Beranda</a>
            <a href="{{ route('cek.status') }}" class="btn btn-outline-primary px-4"><i class="fa fa-search"></i> Cek Status</a>
            @if(session('wa_admin_url'))
            <a href="{{ session('wa_admin_url') }}" target="_blank" class="btn btn-success px-4"><i class="fab fa-whatsapp"></i> Hubungi Admin</a>
            @endif
          </div>
        </div>

        {{-- ═══ STEP 2: QR + UPLOAD ═══ --}}
        @elseif(session('show_qr'))
        <div class="wow fadeInUp">
          {{-- Step indicator --}}
          <div class="donate-step-indicator mb-4">
            <div class="step-dot done"><i class="fa fa-check" style="font-size:12px;"></i></div>
            <div class="step-line active"></div>
            <div class="step-dot active">2</div>
          </div>

          <div class="text-center mb-4">
            <span class="section-label">Langkah 2 dari 2</span>
            <h4 class="mt-2 fw-bold">Scan & Upload Bukti Transfer</h4>
            <p style="color:var(--text-muted);">Halo <strong>{{ session('nama_donatur') }}</strong>, silakan scan QR berikut untuk
              <strong style="color:var(--primary);">Rp {{ number_format(session('nominal_donasi',0),0,',','.') }}</strong>
            </p>
          </div>

          {{-- QR --}}
          <div class="qr-wrap mb-4">
            <div class="qr-inner">
              @if(session('qris_data_uri'))
                {{-- QRIS Dynamic: nominal sudah ter-embed otomatis di dalam QR --}}
                <img src="{{ session('qris_data_uri') }}"
                     style="max-width:220px;border-radius:12px;"
                     alt="QRIS Donasi Rp {{ number_format(session('nominal_donasi',0),0,',','.') }}">
                <p style="color:var(--text-muted);font-size:12.5px;" class="mt-2 mb-1">Scan dengan e-wallet / mobile banking</p>
                <div class="qr-nominal">Rp {{ number_format(session('nominal_donasi',0),0,',','.') }}</div>
                <div style="font-size:11px;color:#16a34a;margin-top:4px;">
                  <i class="fa fa-check-circle me-1"></i>Nominal sudah otomatis terisi di QR ini
                </div>
              @else
                {{-- Fallback QR statis — muncul jika NMID belum diisi di Pengaturan Situs --}}
                <img src="{{ asset('img/qr.png') }}" style="max-width:220px;border-radius:12px;" alt="QRIS">
                <p style="color:var(--text-muted);font-size:12.5px;" class="mt-2 mb-1">Scan dengan e-wallet / mobile banking</p>
                <div class="qr-nominal">Rp {{ number_format(session('nominal_donasi',0),0,',','.') }}</div>
                <div style="font-size:11px;color:#d97706;margin-top:4px;">
                  <i class="fa fa-exclamation-circle me-1"></i>Masukkan nominal <strong>Rp {{ number_format(session('nominal_donasi',0),0,',','.') }}</strong> secara manual saat scan
                </div>
              @endif
            </div>
          </div>

          {{-- Upload form --}}
          <div class="bg-white rounded-4 p-4 shadow-soft border" style="border-color:var(--border)!important;">
            <p class="fw-semibold mb-3"><i class="fa fa-upload text-primary me-2"></i>Sudah transfer? Upload buktinya di sini.</p>

            @if($errors->any())
            <div class="alert alert-danger mb-3">
              @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('donasi.selesai') }}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="_donasi_id"    value="{{ session('donasi_id') }}">
              <input type="hidden" name="_nama_donatur" value="{{ session('nama_donatur') }}">
              <input type="hidden" name="_no_hp"        value="{{ session('no_hp') }}">
              <input type="hidden" name="_nominal"      value="{{ session('nominal_donasi') }}">

              <div class="upload-zone mb-3" onclick="document.getElementById('bukti-file').click()">
                <div id="upload-preview" class="upload-placeholder">
                  <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2 d-block"></i>
                  <p class="fw-semibold mb-1">Klik untuk upload foto bukti transfer</p>
                  <p style="color:var(--text-muted);font-size:12.5px;" class="mb-0">JPG, PNG — Maks 2MB</p>
                </div>
              </div>
              <input type="file" id="bukti-file" name="bukti_transfer" accept="image/*"
                     class="d-none @error('bukti_transfer') is-invalid @enderror" required>
              @error('bukti_transfer')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

              <button class="btn btn-success w-100 py-3" type="submit">
                <i class="fa fa-check-circle me-2"></i>Saya Sudah Transfer
              </button>
            </form>

            <div class="text-center mt-3">
              <a href="{{ url('/donate/uang') }}" style="font-size:13px;color:var(--text-muted);">← Batalkan & mulai ulang</a>
            </div>
          </div>
        </div>

        {{-- ═══ STEP 1: FORM ═══ --}}
        @else
        <div class="wow fadeInUp">
          {{-- Step indicator --}}
          <div class="donate-step-indicator mb-4">
            <div class="step-dot active">1</div>
            <div class="step-line"></div>
            <div class="step-dot">2</div>
          </div>

          <div class="text-center mb-4">
            <span class="section-label">Langkah 1 dari 2</span>
            <h4 class="mt-2 fw-bold">Isi Data & Pilih Nominal</h4>
            <p style="color:var(--text-muted);">Lengkapi data berikut, lalu kami tampilkan QR untuk pembayaran.</p>
          </div>

          @if($errors->any())
          <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
          </div>
          @endif

          <div class="bg-white rounded-4 p-4 p-md-5 shadow-soft border" style="border-color:var(--border)!important;">
            <form method="POST" action="{{ route('donasi.store') }}">
              @csrf

              {{-- Nominal chips --}}
              <div class="mb-4">
                <label class="fw-semibold mb-3 d-block">Pilih Nominal</label>
                <div class="nominal-grid mb-3">
                  @foreach([25000,50000,100000,250000,500000,1000000] as $nom)
                  <button type="button" class="nominal-chip {{ old('nominal')==$nom?'active':'' }}"
                          data-value="{{ $nom }}" onclick="pilihNominal({{ $nom }},this)">
                    Rp {{ number_format($nom,0,',','.') }}
                  </button>
                  @endforeach
                </div>
                <div class="nominal-input-wrap">
                  <span class="nominal-prefix">Rp</span>
                  <input type="number" class="nominal-input form-control @error('nominal') is-invalid @enderror"
                         name="nominal" id="nominal-input"
                         value="{{ old('nominal') }}" placeholder="Atau ketik nominal lain..." min="10000" required>
                  @error('nominal')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
              </div>

              <hr class="my-4" style="border-color:var(--border);">

              {{-- Data donatur --}}
              {{-- [AUTOFILL] Jika user login, data diisi otomatis & field nama+email dikunci --}}
              @php $user = auth()->user(); @endphp
              @if($user)
              <div class="alert d-flex align-items-center gap-2 py-2 px-3 mb-1"
                   style="background:var(--primary-light);border:1px solid rgba(1,179,170,.25);border-radius:10px;font-size:13px;">
                <i class="fa fa-check-circle" style="color:var(--primary);"></i>
                <span>Data diisi otomatis dari akun <strong>{{ $user->name }}</strong></span>
              </div>
              @endif
              <div class="row g-3">
                <div class="col-12">
                  <label>Tujuan Kegiatan</label>
                  <select class="form-select" name="kegiatan_id">
                    <option value="">— Umum / Tidak spesifik —</option>
                    @foreach($kegiatan as $k)
                    <option value="{{ $k->id }}" {{ old('kegiatan_id')==$k->id?'selected':'' }}>{{ $k->nama_kegiatan }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-12">
                  <label>Nama Lengkap <span class="text-danger">*</span></label>
                  <input type="text" name="nama_donatur"
                         class="form-control @error('nama_donatur') is-invalid @enderror"
                         value="{{ old('nama_donatur', $user->name ?? '') }}"
                         placeholder="Nama sesuai identitas"
                         {{ $user ? 'readonly' : '' }} required>
                  @error('nama_donatur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                  <label>No HP / WhatsApp <span class="text-danger">*</span></label>
                  <input type="text" name="no_hp"
                         class="form-control @error('no_hp') is-invalid @enderror"
                         value="{{ old('no_hp', $user->no_hp ?? '') }}"
                         placeholder="+62 8xx xxxx xxxx"
                         {{ ($user && $user->no_hp) ? 'readonly' : '' }} required>
                  @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  @if($user && !$user->no_hp)
                  <div class="form-text">Simpan no HP ke <a href="{{ route('donatur.profile') }}">profil</a> agar terisi otomatis.</div>
                  @endif
                </div>
                <div class="col-md-6">
                  <label>Email <span class="text-muted fw-normal">(opsional)</span></label>
                  <input type="email" name="email"
                         class="form-control"
                         value="{{ old('email', $user->email ?? '') }}"
                         placeholder="email@contoh.com"
                         {{ $user ? 'readonly' : '' }}>
                </div>
                <div class="col-12 mt-2">
                  <button class="btn btn-primary w-100 py-3">
                    Lanjut ke Pembayaran <i class="fa fa-arrow-right ms-2" style="font-size:12px;"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
            <a href="{{ url('/donate') }}" class="btn btn-outline-secondary btn-sm px-3">
              <i class="fa fa-arrow-left me-1"></i> Pilih Jenis Donasi
            </a>
            <a href="{{ route('cek.status') }}" style="font-size:13px;color:var(--text-muted);">
              Sudah pernah donasi? <span style="color:var(--primary);">Cek status →</span>
            </a>
          </div>
          <div class="trust-badges mt-3">
            <span><i class="fa fa-shield-alt text-success me-1"></i>Aman</span>
            <span><i class="fa fa-eye text-primary me-1"></i>Transparan</span>
            <span><i class="fa fa-check-circle text-info me-1"></i>Terverifikasi</span>
          </div>
        </div>
        @endif

      </div>
    </div>
  </div>
</section>

<script>
function pilihNominal(val, btn) {
  document.querySelectorAll('.nominal-chip').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('nominal-input').value = val;
}
document.getElementById('nominal-input')?.addEventListener('input', function() {
  document.querySelectorAll('.nominal-chip').forEach(b => b.classList.remove('active'));
});
const fileInput = document.getElementById('bukti-file');
if (fileInput) {
  fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('upload-preview').innerHTML =
        `<img src="${e.target.result}" style="max-height:160px;border-radius:8px;object-fit:contain;" alt="Preview">
         <p style="color:var(--text-muted);font-size:12px;" class="mt-2 mb-0">${file.name}</p>`;
    };
    reader.readAsDataURL(file);
  });
}
</script>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
