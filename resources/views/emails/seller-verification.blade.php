<div style="font-family: Arial, sans-serif;">
    <h2>Verifikasi Akun Penjual - MarketPlace</h2>
    <p>Halo, {{ $user->name }}!</p>
    <p>Terima kasih telah mendaftar sebagai penjual di MarketPlace. Silakan verifikasi email Anda dengan mengklik tombol di bawah ini.</p>
    <p style="margin: 24px 0;">
        <a href="{{ $verificationUrl }}" style="background:#2563eb;color:#fff;padding:12px 16px;border-radius:6px;text-decoration:none;">Verifikasi Email Saya</a>
    </p>
    <p>Link verifikasi akan kedaluwarsa dalam 24 jam.</p>
    <p>Jika Anda tidak melakukan pendaftaran, abaikan email ini.</p>
</div>