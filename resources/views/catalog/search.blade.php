@extends('layouts.public')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl">Hasil Pencarian</h2>
            <form method="GET" action="{{ route('search') }}" class="flex gap-2">
                <input name="q" value="{{ $keyword }}" placeholder="Cari produk atau toko" class="border rounded p-2 w-64 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                <button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded shadow-soft">Search</button>
            </form>
        </div>
        <div class="text-sm text-gray-600 dark:text-gray-300">Keyword: "{{ $keyword }}" — {{ $products->total() }} hasil</div>
    </div>
    <div class="py-6 max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="md:col-span-1">
            <x-filter-sidebar :categories="$categories" :priceRanges="$priceRanges" :provinces="$provinces" :cities="$cities" />
        </div>
        <div class="md:col-span-3">
            @if($products->count() === 0)
                <div class="bg-white dark:bg-gray-900 p-4 rounded shadow-soft">Tidak ada produk ditemukan.</div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="mt-4">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
@endsection
