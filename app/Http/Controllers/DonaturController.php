<?php

namespace App\Http\Controllers;

use App\Models\DonasiMasuk;
use App\Models\PengaturanSitus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DonaturController extends Controller
{
    public function dashboard()
    {
        $setting = PengaturanSitus::getSetting();
        $user    = auth()->user();

        $riwayat = DonasiMasuk::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $totalDonasi  = DonasiMasuk::where('user_id', $user->id)->count();
        $totalNominal = DonasiMasuk::where('user_id', $user->id)->where('status', 'valid')->sum('nominal');
        $pending      = DonasiMasuk::where('user_id', $user->id)->where('status', 'pending')->count();

        return view('donatur.dashboard', compact('setting', 'user', 'riwayat', 'totalDonasi', 'totalNominal', 'pending'));
    }

    public function profile()
    {
        $setting = PengaturanSitus::getSetting();
        $user    = auth()->user();
        return view('donatur.profile', compact('setting', 'user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'no_hp'        => 'nullable|string|max:20',
            'password'     => 'nullable|min:8|confirmed',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}