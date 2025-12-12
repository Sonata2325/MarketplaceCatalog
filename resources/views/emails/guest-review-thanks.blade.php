<div style="font-family: Arial, sans-serif;">
    <h2>Terima kasih atas review Anda</h2>
    <p>Halo {{ $review->guest_name }},</p>
    <p>Terima kasih telah memberikan komentar dan rating untuk produk <strong>{{ $product->name }}</strong>.</p>
    <p>Rating: {{ $review->rating }} · Komentar: {{ $review->comment }}</p>
    <p>Review Anda telah ditampilkan dan akan membantu penjual serta pengunjung lain.</p>
    <p>Salam,
    <br>MarketPlace Team</p>
</div>

