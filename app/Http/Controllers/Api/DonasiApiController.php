<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DonasiMasuk;
use App\Models\Kegiatan;
use App\Models\JenisDonasi;
use Illuminate\Http\Request;

class DonasiApiController extends Controller
{
    /**
     * Get all valid donations
     */
    public function getDonasi()
    {
        $donasi = DonasiMasuk::where('status', 'valid')
            ->with(['jenisDonasi'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Sensor nama dan hapus data sensitif
        $donasi->getCollection()->transform(function ($d) {
            $kata   = explode(' ', trim($d->nama_donatur ?? 'Anonim'));
            $sensor = collect($kata)->map(
                fn($k) =>
                strlen($k) <= 2 ? $k : substr($k, 0, 1) . str_repeat('*', strlen($k) - 2) . substr($k, -1)
            )->join(' ');
            return [
                'id'           => $d->id,
                'nama_donatur' => $sensor,
                'jenis_donasi' => $d->jenisDonasi?->nama_jenis,
                'nominal'      => $d->nominal,
                'status'       => $d->status,
                'created_at'   => $d->created_at,
            ];
        });

        return response()->json(['success' => true, 'data' => $donasi]);
    }

    /**
     * Get all activities
     */
    public function getKegiatan()
    {
        $kegiatan = Kegiatan::orderBy('tanggal', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $kegiatan,
        ]);
    }

    /**
     * Get activity detail
     */
    public function getKegiatanDetail($id)
    {
        $kegiatan = Kegiatan::with('donasiKeluar.donasiMasuk')
            ->find($id);

        if (!$kegiatan) {
            return response()->json([
                'success' => false,
                'message' => 'Kegiatan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $kegiatan,
        ]);
    }

    /**
     * Get donation types
     */
    public function getJenisDonasi()
    {
        $jenisDonasi = JenisDonasi::all();

        return response()->json([
            'success' => true,
            'data' => $jenisDonasi,
        ]);
    }

    /**
     * Get donation statistics
     */
    public function getStatistik()
    {
        $totalDonasi = DonasiMasuk::where('status', 'valid')->count();
        $totalNominal = DonasiMasuk::where('status', 'valid')->sum('nominal');
        $totalKegiatan = Kegiatan::count();
        $totalDonatur = DonasiMasuk::where('status', 'valid')
            ->distinct('nama_donatur')
            ->count('nama_donatur');

        return response()->json([
            'success' => true,
            'data' => [
                'total_donasi' => $totalDonasi,
                'total_nominal' => $totalNominal,
                'total_kegiatan' => $totalKegiatan,
                'total_donatur' => $totalDonatur,
            ],
        ]);
    }
}
