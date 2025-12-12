@extends('layouts.public')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl">{{ $seller->store_name }}</h2>
                <div class="text-sm text-gray-600 dark:text-gray-300">{{ $seller->city }}, {{ $seller->province }} · Bergabung: {{ $seller->created_at->format('d M Y') }}</div>
            </div>
            <form method="GET" class="flex gap-2">
                <input name="q" value="{{ request('q') }}" placeholder="Cari di toko" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                <button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded shadow-soft">Cari</button>
            </form>
        </div>
    </div>
    <div class="py-6 max-w-7xl mx-auto px-4">
        @if($products->count() === 0)
            <div class="bg-white dark:bg-gray-900 p-4 rounded shadow-soft">Belum ada produk.</div>
        @else
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
