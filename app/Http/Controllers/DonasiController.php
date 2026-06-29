<?php

namespace App\Http\Controllers;

use App\Models\DonasiMasuk;
use App\Models\JenisDonasi;
use App\Models\PengaturanSitus;
use App\Services\DiscordNotificationService;
use App\Services\QrisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DonasiController extends Controller
{
    // ──────────────────────────────────────────
    //  DONASI UANG — Step 1: Simpan & Tampil QR
    // ──────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id'  => 'nullable|exists:kegiatan,id',
            'nama_donatur' => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'nominal'      => 'required|numeric|min:10000',
        ]);

        $jenisDonasi = JenisDonasi::firstOrCreate(
            ['nama_jenis' => 'Uang'],
            ['deskripsi'  => 'Donasi berupa uang / transfer']
        );

        $donasi = DonasiMasuk::create([
            'jenis_donasi_id' => $jenisDonasi->id,
            'kegiatan_id'     => $request->kegiatan_id,
            'nama_donatur'    => $request->nama_donatur,
            'email'           => $request->email,
            'no_hp'           => $request->no_hp,
            'nominal'         => $request->nominal,
            'status'          => 'pending',
            'user_id'         => auth()->id(),
        ]);

        // Notifikasi Discord — donasi masuk baru
        $setting = PengaturanSitus::getSetting();
        if ($setting->discord_webhook) {
            $kegiatan = $donasi->kegiatan?->nama_kegiatan;
            DiscordNotificationService::notifikasiDonasiMasuk(
                $setting->discord_webhook,
                $request->nama_donatur,
                $request->no_hp,
                $request->nominal,
                $jenisDonasi->nama_jenis,
                $kegiatan,
                $request->email
            );
        }

        // Generate QRIS Dynamic — QR berisi nominal donasi yang tepat.
        // Jika NMID belum dikonfigurasi admin, fallback ke gambar statis.
        $qrisDataUri = null;
        if (filled($setting->qris_nmid) && filled($setting->qris_merchant_name)) {
            $qrisDataUri = QrisService::generateDataUri(
                $setting->qris_nmid,
                $setting->qris_merchant_name,
                (int) $request->nominal
            );
        }

        return redirect()->route('donate.uang')
            ->with('show_qr', true)
            ->with('donasi_id', $donasi->id)
            ->with('nama_donatur', $request->nama_donatur)
            ->with('no_hp', $request->no_hp)
            ->with('nominal_donasi', $request->nominal)
            ->with('qris_data_uri', $qrisDataUri);
    }

    // ──────────────────────────────────────────
    //  DONASI UANG — Step 2: Upload Bukti Transfer
    // ──────────────────────────────────────────
    public function selesai(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bukti_transfer' => 'required|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('donate.uang')
                ->withErrors($validator)
                ->with('show_qr', true)
                ->with('donasi_id', $request->_donasi_id)
                ->with('nama_donatur', $request->_nama_donatur)
                ->with('no_hp', $request->_no_hp)
                ->with('nominal_donasi', $request->_nominal);
        }

        // BUG FIX: prioritaskan hidden input (lebih reliable dari session
        // yang bisa expired/hilang kalau tab lama dibiarkan).
        $id      = filled($request->_donasi_id)   ? $request->_donasi_id   : session('donasi_id');
        $nama    = filled($request->_nama_donatur) ? $request->_nama_donatur : session('nama_donatur');
        $noHp    = filled($request->_no_hp)        ? $request->_no_hp        : session('no_hp');
        $nominal = filled($request->_nominal)      ? $request->_nominal      : session('nominal_donasi');

        // [SECURITY FIX] Validasi kepemilikan donasi sebelum upload (cegah IDOR).
        // Izinkan jika donasi milik user yang login, atau donasi guest (user_id NULL).
        $donasi = DonasiMasuk::where('id', $id)
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhereNull('user_id');
            })
            ->first();

        if (!$donasi) {
            abort(403, 'Anda tidak memiliki akses ke donasi ini.');
        }

        if ($request->hasFile('bukti_transfer')) {
            $donasi->bukti_transfer = $request->file('bukti_transfer')
                ->store('bukti-donasi', 'public');
            $donasi->save();
        }

        // Notifikasi Discord — bukti sudah diupload
        $setting = PengaturanSitus::getSetting();
        if ($setting->discord_webhook) {
            DiscordNotificationService::notifikasiBuktiUpload(
                $setting->discord_webhook,
                $nama,
                $nominal
            );
        }

        // Notifikasi WA Admin (tetap dipertahankan)
        $noWa    = $setting->telepon ? preg_replace('/\D/', '', $setting->telepon) : '6281234567890';
        $tanggal = now()->translatedFormat('d M Y H:i');
        $pesan   = urlencode(
            "🔔 *Konfirmasi Donasi Uang*\n\n" .
            "Nama: {$nama}\n" .
            "No HP: {$noHp}\n" .
            "Nominal: Rp " . number_format($nominal, 0, ',', '.') . "\n" .
            "Tanggal: {$tanggal}\n\n" .
            "Bukti transfer telah diupload. Mohon segera diverifikasi. Terima kasih 🙏"
        );

        // Redirect: jika sudah login → dashboard, jika guest → cek status
        $redirectRoute = auth()->check() ? 'donatur.dashboard' : 'cek.status';

        return redirect()->route($redirectRoute)
            ->with('donasi_sukses', true)
            ->with('success', auth()->check()
                ? 'Donasi Anda berhasil dikirim dan sedang diverifikasi! Terima kasih, ' . $nama . '.'
                : 'Donasi berhasil dikirim! Gunakan nama atau email Anda untuk cek status donasi.')
            ->with('nama_donatur', $nama)
            ->with('nominal_donasi', $nominal)
            ->with('wa_admin_url', "https://wa.me/{$noWa}?text={$pesan}");
    }

    // ──────────────────────────────────────────
    //  DONASI BARANG
    // ──────────────────────────────────────────
    public function storeBarang(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'kegiatan_id'  => 'nullable|exists:kegiatan,id',
            'jenis_barang' => 'required|string|max:255',
            // BUG FIX: jumlah disimpan sbg integer di DB, validasi numeric
            'jumlah'       => 'required|numeric|min:1',
            'alamat'       => 'required|string',
            'metode'       => 'required|string',
            'foto_barang'  => 'nullable|image|max:2048',
        ]);

        $jenisDonasi = JenisDonasi::firstOrCreate(
            ['nama_jenis' => 'Barang'],
            ['deskripsi'  => 'Donasi berupa barang']
        );

        $data = [
            'jenis_donasi_id' => $jenisDonasi->id,
            'kegiatan_id'     => $request->kegiatan_id,
            'nama_donatur'    => $request->nama,
            'nama_barang'     => $request->jenis_barang,
            'jumlah'          => (int) $request->jumlah,
            'status'          => 'pending',
            'user_id'         => auth()->id(),
        ];

        if ($request->hasFile('foto_barang')) {
            $data['bukti_transfer'] = $request->file('foto_barang')
                ->store('bukti-donasi', 'public');
        }

        DonasiMasuk::create($data);

        // Notifikasi Discord
        $setting = PengaturanSitus::getSetting();
        if ($setting->discord_webhook) {
            DiscordNotificationService::notifikasiDonasiBarang(
                $setting->discord_webhook,
                $request->nama,
                $request->no_hp,
                $request->jenis_barang,
                $request->jumlah . ' pcs/unit',
                $request->metode
            );
        }

        $waUrl = $this->kirimNotifWaAdmin(
            'Donasi Barang',
            $request->nama,
            $request->no_hp,
            "Barang: {$request->jenis_barang}, Jumlah: {$request->jumlah}, Metode: {$request->metode}"
        );

        return redirect()->back()
            ->with('success', 'Donasi barang berhasil dikirim! Tim kami akan segera menghubungi Anda.')
            ->with('wa_admin_url', $waUrl);
    }

    // ──────────────────────────────────────────
    //  PROGRAM PLP / RELAWAN
    // ──────────────────────────────────────────
    public function storePlp(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'no_hp'       => 'required|string|max:20',
            'email'       => 'nullable|email|max:255',
            'kegiatan_id' => 'nullable|exists:kegiatan,id',
            'program'     => 'required|string|max:255',
            'bentuk'      => 'required|string|max:255',
            'pesan'       => 'nullable|string',
        ]);

        $jenisDonasi = JenisDonasi::firstOrCreate(
            ['nama_jenis' => 'PLP'],
            ['deskripsi'  => 'Program Langsung Peduli']
        );

        DonasiMasuk::create([
            'jenis_donasi_id' => $jenisDonasi->id,
            'kegiatan_id'     => $request->kegiatan_id,
            'nama_donatur'    => $request->nama,
            'nama_barang'     => "Program: {$request->program} | Bentuk: {$request->bentuk}",
            'status'          => 'pending',
            'user_id'         => auth()->id(),
        ]);

        // Notifikasi Discord
        $setting = PengaturanSitus::getSetting();
        if ($setting->discord_webhook) {
            DiscordNotificationService::notifikasiPendaftaranPlp(
                $setting->discord_webhook,
                $request->nama,
                $request->no_hp,
                $request->program,
                $request->bentuk
            );
        }

        $waUrl = $this->kirimNotifWaAdmin(
            'Program PLP',
            $request->nama,
            $request->no_hp,
            "Program: {$request->program}, Bentuk: {$request->bentuk}" .
            ($request->pesan ? ", Pesan: {$request->pesan}" : '')
        );

        return redirect()->back()
            ->with('success', 'Pendaftaran Program PLP berhasil! Tim kami akan segera menghubungi Anda di ' . $request->no_hp . '.')
            ->with('wa_admin_url', $waUrl);
    }

    // ──────────────────────────────────────────
    //  Helper: Notifikasi WhatsApp Admin
    // ──────────────────────────────────────────
    private function kirimNotifWaAdmin(string $jenis, string $nama, string $noHp, string $detail): string
    {
        $setting = PengaturanSitus::getSetting();
        $noWa    = $setting->telepon ? preg_replace('/\D/', '', $setting->telepon) : '6281234567890';
        $tanggal = now()->translatedFormat('d M Y H:i');
        $pesan   = urlencode(
            "🔔 *{$jenis} Baru*\n\n" .
            "Nama: {$nama}\n" .
            "No HP: {$noHp}\n" .
            "Detail: {$detail}\n" .
            "Tanggal: {$tanggal}\n\n" .
            "Silakan tindak lanjuti. Terima kasih 🙏"
        );
        return "https://wa.me/{$noWa}?text={$pesan}";
    }
}
