@extends('layouts.public')

@section('content')
    <x-hero-banner />
    <x-category-grid :categories="$categories" />
    <div class="py-6 max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="md:col-span-1">
            <x-filter-sidebar :categories="$categories" :priceRanges="$priceRanges" :provinces="$provinces ?? []" :cities="$cities ?? []" />
        </div>
        <div class="md:col-span-3">
            @if($products->count() === 0)
                <div class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 p-4 rounded">Tidak ada produk ditemukan.</div>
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
