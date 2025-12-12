@extends('layouts.seller')

@section('content')
<h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Ulasan Produk</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
  <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
    <div class="text-sm text-gray-900 dark:text-gray-100">Rata-rata Rating</div>
    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($avgRating, 1) }}</div>
  </div>
  <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
    <div class="text-sm text-gray-900 dark:text-gray-100">Total Ulasan Disetujui</div>
    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $totalReviews }}</div>
  </div>
</div>

@if($reviews->count() === 0)
  <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">Belum ada ulasan.</div>
@else
  <div class="space-y-4">
    @foreach($reviews as $r)
      <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="flex items-center justify-between">
          <div>
            <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $r->product?->name ?? 'Produk tidak diketahui' }}</div>
            <div class="text-sm text-gray-900 dark:text-gray-100">Oleh: {{ $r->user?->name ?? 'Tamu' }}</div>
          </div>
          <div class="text-right">
            <div class="text-sm text-gray-900 dark:text-gray-100">Rating</div>
            <div class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $r->rating }}</div>
          </div>
        </div>
        <p class="mt-2 text-gray-900 dark:text-gray-100">{{ \Illuminate\Support\Str::limit($r->comment, 180) }}</p>
        <div class="mt-3 flex items-center justify-between text-sm">
          <span class="px-2 py-1 rounded {{ $r->is_approved ? 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300' : 'bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300' }}">
            {{ $r->is_approved ? 'Disetujui' : 'Menunggu Persetujuan' }}
          </span>
          <a href="{{ route('seller.reviews.show', $r) }}" class="text-blue-600 hover:underline">Lihat Detail</a>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-4">
    {{ $reviews->links() }}
  </div>
@endif
@endsection

