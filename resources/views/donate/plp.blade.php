@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Program PLP', 'crumbs' => [['Donasi', url('/donate')], ['Program PLP', '#']]])

<section class="section-gap">
  <div class="container">

    @if(session('success'))
    <div class="alert alert-success d-flex align-items-start gap-3 mb-5">
      <i class="fa fa-check-circle fa-lg mt-1" style="flex-shrink:0;"></i>
      <div>
        {{ session('success') }}
        @if(session('wa_admin_url'))
        <div class="mt-2"><a href="{{ session('wa_admin_url') }}" target="_blank" class="btn btn-success btn-sm"><i class="fab fa-whatsapp me-1"></i>Hubungi Admin</a></div>
        @endif
      </div>
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-5 align-items-start">

      {{-- Info --}}
      <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">
        <span class="section-label">Relawan</span>
        <h3 class="section-title mt-2 mb-3">Apa itu Program PLP?</h3>
        <p style="color:var(--text-light);" class="mb-4">
          <strong>PLP (Program Langsung Peduli)</strong> adalah program yang memungkinkan Anda
          terlibat langsung dalam kegiatan sosial Albaari Foundation sebagai relawan aktif di lapangan.
        </p>

        <div class="d-flex flex-column gap-3 mb-4">
          @foreach([
            ['fa-hands-helping','Distribusi Bantuan','Ikut serta menyalurkan bantuan ke penerima manfaat.'],
            ['fa-chalkboard-teacher','Relawan Pendidikan','Ajar dan dampingi anak-anak kurang mampu.'],
            ['fa-heart','Bakti Sosial','Terlibat dalam kegiatan sosial dan pengabdian masyarakat.'],
            ['fa-people-carry','Kegiatan Lapangan','Bantu respon darurat dan program komunitas.'],
          ] as [$icon,$title,$desc])
          <div class="d-flex gap-3 p-3 rounded-3" style="background:var(--light);border:1px solid var(--border);">
            <div style="width:40px;height:40px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;">
              <i class="fa {{ $icon }}"></i>
            </div>
            <div>
              <strong style="font-size:13.5px;">{{ $title }}</strong>
              <p class="mb-0" style="font-size:13px;color:var(--text-muted);">{{ $desc }}</p>
            </div>
          </div>
          @endforeach
        </div>

        <div class="p-4 rounded-3" style="background:var(--primary-light);border:1px solid rgba(1,179,170,.2);">
          <p class="fw-bold mb-1" style="font-size:13.5px;"><i class="fa fa-info-circle text-primary me-2"></i>Syarat Bergabung</p>
          <p class="mb-0" style="font-size:13px;color:var(--text-light);">
            Terbuka untuk semua kalangan. Tidak diperlukan keahlian khusus — cukup niat dan semangat untuk berbagi.
          </p>
        </div>
      </div>

      {{-- Form --}}
      <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.25s">
        <span class="section-label">Daftar Sekarang</span>
        <h3 class="section-title mt-2 mb-3">Formulir Pendaftaran Relawan</h3>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-soft border" style="border-color:var(--border)!important;">
          <form method="POST" action="{{ route('donate.plp.store') }}">
            @csrf
            @php $user = auth()->user(); @endphp
            @if($user)
            <div class="alert d-flex align-items-center gap-2 py-2 px-3 mb-3"
                 style="background:var(--primary-light);border:1px solid rgba(1,179,170,.25);border-radius:10px;font-size:13px;">
              <i class="fa fa-check-circle" style="color:var(--primary);"></i>
              <span>Data diisi otomatis dari akun <strong>{{ $user->name }}</strong></span>
            </div>
            @endif
            <div class="row g-3">
              <div class="col-12">
                <label>Kegiatan yang Dituju</label>
                <select class="form-select @error('kegiatan_id') is-invalid @enderror" name="kegiatan_id">
                  <option value="">-- Umum / Tidak spesifik --</option>
                  @foreach($kegiatan as $k)
                  <option value="{{ $k->id }}" {{ old('kegiatan_id')==$k->id?'selected':'' }}>{{ $k->nama_kegiatan }}</option>
                  @endforeach
                </select>
                @error('kegiatan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-6">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $user->name ?? '') }}"
                       placeholder="Nama Anda"
                       {{ $user ? 'readonly' : '' }} required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
              <div class="col-12">
                <label>Email <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email', $user->email ?? '') }}"
                       placeholder="email@contoh.com"
                       {{ $user ? 'readonly' : '' }}>
              </div>
              <div class="col-md-6">
                <label>Pilih Program <span class="text-danger">*</span></label>
                <select name="program" class="form-select">
                  @foreach(['Bakti Sosial','Relawan Pendidikan','Distribusi Bantuan','Kegiatan Lapangan'] as $p)
                  <option value="{{ $p }}" {{ old('program')==$p?'selected':'' }}>{{ $p }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label>Bentuk Partisipasi <span class="text-danger">*</span></label>
                <select name="bentuk" class="form-select">
                  @foreach(['Relawan Langsung'=>'Relawan','Donasi Uang'=>'Donasi Uang','Donasi Barang'=>'Donasi Barang'] as $label => $val)
                  <option value="{{ $val }}" {{ old('bentuk')==$val?'selected':'' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label>Pesan / Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                <textarea name="pesan" class="form-control" rows="3"
                          placeholder="Ceritakan motivasi Anda bergabung...">{{ old('pesan') }}</textarea>
              </div>
              <div class="col-12 mt-2">
                <div class="d-flex gap-2">
                  <a href="{{ url('/donate') }}" class="btn btn-outline-secondary py-3 px-4 flex-shrink-0">
                    <i class="fa fa-arrow-left"></i>
                  </a>
                  <button class="btn btn-primary w-100 py-3">
                    Daftar Program PLP <i class="fa fa-paper-plane ms-2" style="font-size:12px;"></i>
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<a href="#" class="btn back-to-top"><i class="bi bi-arrow-up"></i></a>
@endsection
