@extends('layouts.app')
@section('content')

@include('partials.page-header', ['title' => 'Donasi Barang', 'crumbs' => [['Donasi', url('/donate')], ['Donasi Barang', '#']]])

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
        <span class="section-label">Donasi Barang</span>
        <h3 class="section-title mt-2 mb-3">Barang yang Kami Terima</h3>
        <p style="color:var(--text-light);" class="mb-4">Pastikan barang dalam kondisi baik dan masih dapat digunakan.</p>

        <div class="row g-3 mb-4">
          @foreach([['fa-tshirt','Pakaian Layak Pakai','Semua ukuran, bersih & rapi'],['fa-book','Buku & Alat Tulis','Buku pelajaran, alat gambar, dll'],['fa-shopping-basket','Sembako','Beras, minyak, dan kebutuhan pokok'],['fa-couch','Peralatan Rumah','Kondisi baik & berfungsi']] as [$icon,$title,$desc])
          <div class="col-6">
            <div class="p-3 h-100 rounded-3" style="background:var(--light);border:1px solid var(--border);">
              <i class="fa {{ $icon }} mb-2 d-block" style="color:var(--primary);font-size:18px;"></i>
              <strong style="font-size:13px;">{{ $title }}</strong>
              <p class="mb-0" style="font-size:12px;color:var(--text-muted);">{{ $desc }}</p>
            </div>
          </div>
          @endforeach
        </div>

        <div class="p-4 rounded-3" style="background:var(--primary-light);border:1px solid rgba(1,179,170,.2);">
          <p class="fw-bold mb-2" style="font-size:13.5px;"><i class="fa fa-truck text-primary me-2"></i>Metode Pengiriman</p>
          <p class="mb-1" style="font-size:13px;color:var(--text-light);"><i class="fa fa-check text-primary me-2"></i>Diantar langsung ke kantor kami</p>
          <p class="mb-0" style="font-size:13px;color:var(--text-light);"><i class="fa fa-check text-primary me-2"></i>Dijemput oleh tim kami (hubungi dulu)</p>
        </div>
      </div>

      {{-- Form --}}
      <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.25s">
        <span class="section-label">Isi Formulir</span>
        <h3 class="section-title mt-2 mb-3">Form Donasi Barang</h3>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-soft border" style="border-color:var(--border)!important;">
          <form method="POST" action="{{ route('donate.barang.store') }}" enctype="multipart/form-data">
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
                <label>Tujuan Kegiatan</label>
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
              <div class="col-md-6">
                <label>Jenis Barang <span class="text-danger">*</span></label>
                <input type="text" name="jenis_barang" class="form-control" value="{{ old('jenis_barang') }}" placeholder="Contoh: Pakaian Anak" required>
              </div>
              <div class="col-md-6">
                <label>Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}" placeholder="Contoh: 10" min="1" required>
              </div>
              <div class="col-12">
                <label>Alamat Penjemputan <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap Anda" required>{{ old('alamat') }}</textarea>
              </div>
              <div class="col-12">
                <label>Metode Pengiriman <span class="text-danger">*</span></label>
                <select name="metode" class="form-select">
                  <option value="Diantar Sendiri" {{ old('metode')=='Diantar Sendiri'?'selected':'' }}>Diantar Sendiri</option>
                  <option value="Dijemput" {{ old('metode')=='Dijemput'?'selected':'' }}>Dijemput oleh Tim Kami</option>
                </select>
              </div>
              <div class="col-12">
                <label>Foto Barang <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="file" name="foto_barang" class="form-control" accept="image/*">
                <div class="form-text">Upload foto agar tim kami dapat mempersiapkan penerimaan.</div>
              </div>
              <div class="col-12 mt-2">
                <div class="d-flex gap-2">
                  <a href="{{ url('/donate') }}" class="btn btn-outline-secondary py-3 px-4 flex-shrink-0">
                    <i class="fa fa-arrow-left"></i>
                  </a>
                  <button class="btn btn-primary w-100 py-3">
                    Kirim Donasi Barang <i class="fa fa-paper-plane ms-2" style="font-size:12px;"></i>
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
