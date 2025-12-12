@extends('layouts.public')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-semibold text-2xl md:text-3xl mb-4">Detail Produk</h2>
    </div>
    <div class="py-6 max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            @php($main = $product->primary_image)
            @if($main && $main->full_url)
                <img src="{{ $main->full_url }}" class="w-full h-96 object-cover rounded-lg shadow-soft"/>
            @else
                <div class="w-full h-96 bg-gray-200 dark:bg-gray-800 rounded-lg"></div>
            @endif
            <div class="grid grid-cols-5 gap-2 mt-3">
                @foreach($product->images as $img)
                    @if($img->full_url)
                        <img src="{{ $img->full_url }}" class="h-20 w-full object-cover rounded-md"/>
                    @else
                        <div class="h-20 bg-gray-200 dark:bg-gray-800 rounded-md"></div>
                    @endif
                @endforeach
            </div>
        </div>
        <div>
            <h3 class="text-2xl md:text-3xl font-semibold">{{ $product->name }}</h3>
            <div class="text-primary-700 dark:text-primary-400 font-bold text-2xl mt-1">Rp {{ number_format($product->price,0,',','.') }}</div>
            <div class="text-sm text-gray-600 dark:text-gray-300 mt-1">Rating: {{ number_format($product->average_rating,1) }} ({{ $product->total_reviews }})</div>
            <div class="mt-2 text-gray-700 dark:text-gray-200">Sold: {{ $product->sold_count }} | Stok: {{ $product->stock }}</div>
            <div class="mt-4 border rounded-lg p-4 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-soft">
                <div class="font-semibold">Toko</div>
                <div class="text-sm text-gray-600 dark:text-gray-300"><a href="{{ route('stores.show', $product->seller->id) }}" class="underline">{{ $product->seller->store_name }}</a></div>
                <div class="text-sm text-gray-600 dark:text-gray-300">{{ $product->seller->pic_city }}, {{ $product->seller->pic_province }}</div>
            </div>
            <div class="mt-4">
                <h4 class="font-semibold mb-2">Deskripsi</h4>
                <div class="prose max-w-none dark:prose-invert">{!! nl2br(e($product->description)) !!}</div>
            </div>
            <div class="mt-6">
                <h4 class="font-semibold mb-2">Tulis Review</h4>
                <x-rating-form :product="$product" />
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4">
        <h4 class="font-semibold mb-2">Ulasan</h4>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-lg shadow-soft">
            @foreach($ratings as $r)
                <x-review-item :review="$r" />
            @endforeach
            <div class="mt-2">{{ $ratings->links() }}</div>
        </div>
        <h4 class="font-semibold mt-6 mb-2">Produk Terkait</h4>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($related as $rp)
                <x-product-card :product="$rp" />
            @endforeach
        </div>
    </div>
@endsection
