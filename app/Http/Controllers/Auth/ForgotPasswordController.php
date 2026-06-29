<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // ── Halaman form input email ──────────────────────
    public function showForgotForm()
    {
        $setting = \App\Models\PengaturanSitus::getSetting();
        return view('forgot-password', compact('setting'));
    }

    // ── Proses kirim token reset ──────────────────────
    public function sendResetToken(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem kami.',
        ]);

        $email = $request->email;
        $token = Str::random(64);

        // Hapus token lama milik email ini, simpan yang baru
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        DB::table('password_reset_tokens')->insert([
            'email'      => $email,
            'token'      => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        $resetUrl = route('password.reset.form', ['token' => $token, 'email' => $email]);

        // Coba kirim email — jika gagal (SMTP belum dikonfigurasi), fallback ke log
        try {
            Mail::send('emails.reset-password', ['resetUrl' => $resetUrl, 'email' => $email], function ($m) use ($email) {
                $m->to($email)->subject('Reset Password — Albaari Foundation');
            });
            $sent = true;
        } catch (\Throwable $e) {
            $sent = false;
            Log::warning('[ForgotPassword] Mail gagal dikirim: ' . $e->getMessage());
            Log::info('[ForgotPassword] Reset URL untuk ' . $email . ': ' . $resetUrl);
        }

        return back()->with([
            'status'   => 'sent',
            'email'    => $email,
            'sent'     => $sent,
            'resetUrl' => $sent ? null : $resetUrl, // tampilkan link jika mail gagal (dev only)
        ]);
    }

    // ── Halaman form reset password baru ─────────────
    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (!$token || !$email) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Link reset tidak valid.']);
        }

        $setting = \App\Models\PengaturanSitus::getSetting();
        return view('reset-password', compact('token', 'email', 'setting'));
    }

    // ── Proses reset password ─────────────────────────
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'token'                 => 'required',
            'password'              => 'required|confirmed|min:8',
        ]);

        // Cari token yang valid (maks 60 menit)
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Link reset tidak valid atau sudah kadaluarsa.']);
        }

        if (!Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Token tidak valid. Silakan minta link reset baru.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Link reset sudah kadaluarsa (60 menit). Silakan minta ulang.']);
        }

        // Update password
        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Hapus token setelah digunakan
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }
}
