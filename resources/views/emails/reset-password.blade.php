<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background:#f5f9f9; margin:0; padding:0; color:#2e3f42; }
    .wrap { max-width:560px; margin:40px auto; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(1,179,170,.1); }
    .header { background:linear-gradient(135deg,#0d1b1e,#152428); padding:36px 40px; text-align:center; }
    .header h1 { color:#01B3AA; font-size:1.5rem; margin:0; }
    .header p { color:rgba(255,255,255,.5); font-size:13px; margin:6px 0 0; }
    .body { padding:36px 40px; }
    .body p { font-size:15px; line-height:1.75; color:#2e3f42; }
    .btn { display:inline-block; background:linear-gradient(135deg,#E88F32,#f0a040); color:#fff!important; text-decoration:none; padding:14px 36px; border-radius:50px; font-weight:700; font-size:15px; margin:20px 0; }
    .note { font-size:12.5px; color:#8fa3a6; margin-top:20px; padding-top:20px; border-top:1px solid #eaf4f3; }
    .footer { background:#f5f9f9; padding:20px 40px; text-align:center; font-size:12px; color:#8fa3a6; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="header">
      <h1>Albaari Foundation</h1>
      <p>Reset Password Akun Donatur</p>
    </div>
    <div class="body">
      <p>Halo,</p>
      <p>Kami menerima permintaan untuk mereset password akun dengan email <strong>{{ $email }}</strong>.</p>
      <p>Klik tombol di bawah untuk membuat password baru:</p>
      <div style="text-align:center;">
        <a href="{{ $resetUrl }}" class="btn">Reset Password Sekarang</a>
      </div>
      <p class="note">
        Link ini hanya berlaku selama <strong>60 menit</strong>. Jika Anda tidak meminta reset password, abaikan email ini — akun Anda tetap aman.<br><br>
        Atau salin link ini ke browser:<br>
        <a href="{{ $resetUrl }}" style="color:#01B3AA;word-break:break-all;">{{ $resetUrl }}</a>
      </p>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} Albaari Foundation. Semua hak dilindungi.
    </div>
  </div>
</body>
</html>
