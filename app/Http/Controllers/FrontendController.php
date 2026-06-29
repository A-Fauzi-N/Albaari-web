<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Testimoni;
use App\Models\Tim;
use App\Models\PengaturanSitus;
use App\Models\DonasiMasuk;
use App\Models\DonasiKeluar;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    private function setting()
    {
        return PengaturanSitus::getSetting();
    }

    private function statsTransparansi()
    {
        $totalMasuk   = DonasiMasuk::where('status', 'valid')->sum('nominal');
        $totalKeluar  = DonasiKeluar::sum('jumlah');
        $saldo        = max(0, $totalMasuk - $totalKeluar);
        $totalDonatur = DonasiMasuk::where('status', 'valid')->distinct('nama_donatur')->count('nama_donatur');
        return compact('totalMasuk', 'totalKeluar', 'saldo', 'totalDonatur');
    }

    private function kegiatanList()
    {
        return Kegiatan::orderBy('nama_kegiatan')->get();
    }

    // Reusable stats untuk dipakai di home, about, dll.
    private function statsHalaman(): array
    {
        return [
            'statPenerima' => DonasiMasuk::where('status', 'valid')->distinct('nama_donatur')->count('nama_donatur'),
            'statProgram'  => Kegiatan::count(),
            'statRelawan'  => Tim::where('is_active', true)->count(),
            'statKegiatan' => Kegiatan::count(), // kolom is_active tidak ada di tabel kegiatan
        ];
    }

    public function home()
    {
        $setting    = $this->setting();
        $kegiatan   = Kegiatan::latest()->take(3)->get();
        $testimonis = Testimoni::where('is_active', true)->latest()->take(6)->get();
        $tims       = Tim::where('is_active', true)->orderBy('urutan')->take(4)->get();

        $transparansi   = $this->statsTransparansi();
        $donaturTerbaru = DonasiMasuk::where('status', 'valid')
            ->whereNotNull('nominal')
            ->latest()
            ->take(5)
            ->get();

        return view('home', array_merge(
            compact('kegiatan', 'testimonis', 'tims', 'setting', 'transparansi', 'donaturTerbaru'),
            $this->statsHalaman()
        ));
    }

    public function about()
    {
        $setting = $this->setting();
        $tims    = Tim::where('is_active', true)->orderBy('urutan')->get();

        return view('about', array_merge(
            compact('tims', 'setting'),
            $this->statsHalaman()
        ));
    }

    public function causes()
    {
        $kegiatan = Kegiatan::latest()->paginate(9);
        $setting  = $this->setting();

        return view('causes', compact('kegiatan', 'setting'));
    }

    public function kegiatanDetail($id)
    {
        $kegiatan        = Kegiatan::findOrFail($id);
        $setting         = $this->setting();
        $totalDisalurkan = $kegiatan->donasiKeluars()->sum('jumlah');
        $shareUrl        = url('/kegiatan/' . $kegiatan->id);
        $shareText       = urlencode('Yuk dukung kegiatan sosial "' . $kegiatan->nama_kegiatan . '" dari Albaari Foundation! ' . $shareUrl);

        return view('kegiatan-detail', compact('kegiatan', 'totalDisalurkan', 'setting', 'shareUrl', 'shareText'));
    }

    public function team()
    {
        $tims    = Tim::where('is_active', true)->orderBy('urutan')->get();
        $setting = $this->setting();

        return view('team', compact('tims', 'setting'));
    }

    public function testimonial()
    {
        $testimonis = Testimoni::where('is_active', true)->latest()->get();
        $setting    = $this->setting();

        return view('testimonial', compact('testimonis', 'setting'));
    }

    public function contact()
    {
        $setting = $this->setting();

        return view('contact', compact('setting'));
    }

    public function service()
    {
        $setting = $this->setting();

        return view('service', compact('setting'));
    }

    public function donateIndex()
    {
        $setting      = $this->setting();
        $transparansi = $this->statsTransparansi();

        return view('donate.index', compact('setting', 'transparansi'));
    }

    public function donateUang()
    {
        $setting  = $this->setting();
        $kegiatan = $this->kegiatanList();

        return view('donate.uang', compact('setting', 'kegiatan'));
    }

    public function donateBarang()
    {
        $setting  = $this->setting();
        $kegiatan = $this->kegiatanList();

        return view('donate.barang', compact('setting', 'kegiatan'));
    }

    public function donatePlp()
    {
        $setting  = $this->setting();
        $kegiatan = $this->kegiatanList();

        return view('donate.plp', compact('setting', 'kegiatan'));
    }

    public function transparansi()
    {
        $setting      = $this->setting();
        $transparansi = $this->statsTransparansi();

        $riwayat = DonasiMasuk::where('status', 'valid')
            ->latest()
            ->paginate(20);

        $chartData = DonasiMasuk::where('status', 'valid')
            ->whereNotNull('nominal')
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, SUM(nominal) as total")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('transparansi', compact('setting', 'transparansi', 'riwayat', 'chartData'));
    }

    public function cekStatus(Request $request)
    {
        $setting = $this->setting();
        $donasi  = null;

        if ($request->filled('email')) {
            $q = DonasiMasuk::with('jenisDonasi')
                ->where(function ($q) use ($request) {
                    $q->where('email', 'like', '%' . $request->email . '%')
                      ->orWhere('nama_donatur', 'like', '%' . $request->email . '%');
                })
                ->latest()
                ->take(20);

            // Jika sudah login, tampilkan data lengkap.
            // Jika belum login, tetap tampilkan tapi sensor nama & sembunyikan kontak.
            $donasi = $q->get();
        }

        $isGuest = !auth()->check();

        return view('cek-status', compact('setting', 'donasi', 'isGuest'));
    }
}