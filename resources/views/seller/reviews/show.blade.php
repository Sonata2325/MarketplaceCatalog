@extends('layouts.seller')

@section('content')
<h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Detail Ulasan</h2>

<div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
  <div class="flex items-center justify-between">
    <div>
      <div class="font-semibold text-gray-900 dark:text-gray-100">Produk: {{ $review->product?->name ?? 'Tidak diketahui' }}</div>
      <div class="text-sm text-gray-900 dark:text-gray-100">Oleh: {{ $review->user?->name ?? 'Tamu' }}</div>
    </div>
    <div class="text-right">
      <div class="text-sm text-gray-900 dark:text-gray-100">Rating</div>
      <div class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $review->rating }}</div>
    </div>
  </div>
  <p class="mt-3 text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $review->comment }}</p>
  <div class="mt-3">
    <span class="px-2 py-1 rounded {{ $review->is_approved ? 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300' : 'bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300' }}">
      {{ $review->is_approved ? 'Disetujui' : 'Menunggu Persetujuan' }}
    </span>
  </div>
</div>

<div class="mt-4">
  <a href="{{ route('seller.reviews.index') }}" class="text-blue-600 hover:underline">← Kembali ke daftar ulasan</a>
  <a href="{{ route('seller.products.show', $review->product) }}" class="ml-4 text-gray-900 dark:text-gray-100 hover:underline">Lihat Produk</a>
@endsection

