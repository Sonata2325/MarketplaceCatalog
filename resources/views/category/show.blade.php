@extends('layouts.public')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-semibold text-2xl">Kategori: {{ $category->name }}</h2>
        <nav class="text-sm text-gray-600 dark:text-gray-300">
            @foreach($breadcrumb as $b)
                <a href="{{ route('categories.show', $b->slug) }}" class="underline">{{ $b->name }}</a>
                @if(!$loop->last) &raquo; @endif
            @endforeach
        </nav>
    </div>
    <div class="py-6 max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="md:col-span-1">
            <x-filter-sidebar :categories="$category->parent ? $category->parent->children : $category->children" :priceRanges="app(\App\Services\FilterService::class)->getPriceRanges()" :provinces="$provinces" :cities="$cities" />
        </div>
        <div class="md:col-span-3">
            @if($products->count() === 0)
                <div class="bg-white dark:bg-gray-900 p-4 rounded shadow-soft">Tidak ada produk dalam kategori ini.</div>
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
