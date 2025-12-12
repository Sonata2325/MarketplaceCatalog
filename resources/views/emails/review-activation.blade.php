<div style="font-family: Arial, sans-serif;">
    <h2>Aktivasi Review Produk</h2>
    <p>Halo {{ $review->guest_name }},</p>
    <p>Terima kasih telah menulis review untuk produk <strong>{{ $product->name }}</strong>.</p>
    <p>Untuk menampilkan review Anda ke publik, silakan aktivasi dengan klik tautan di bawah ini:</p>
    <p><a href="{{ $url }}" style="background:#2563eb;color:#fff;padding:10px 16px;text-decoration:none;border-radius:4px;">Aktivasi Review</a></p>
    <p>Jika tombol tidak berfungsi, salin tautan berikut ke browser:</p>
    <p>{{ $url }}</p>
    <hr>
    <p>Terima kasih,<br>Tim Market Place</p>
</div>

