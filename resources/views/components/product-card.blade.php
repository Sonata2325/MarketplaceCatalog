@props(['product'])
<div class="border dark:border-gray-800 rounded-lg overflow-hidden bg-white dark:bg-gray-900 transition shadow-soft hover:shadow-md">
    <a href="{{ route('products.show', $product->slug) }}" class="block">
        @php($img = $product->primary_image)
        @if($img && $img->full_url)
            <img src="{{ $img->full_url }}" class="w-full h-44 object-cover" alt="{{ $product->name }}" />
        @else
            <div class="w-full h-44 bg-gray-200 dark:bg-gray-800"></div>
        @endif
    </a>
    <div class="p-3">
        <div class="font-semibold line-clamp-2 text-gray-900 dark:text-gray-100"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></div>
        <div class="text-primary-700 dark:text-primary-400 font-bold">Rp {{ number_format($product->price,0,',','.') }}</div>
        <div class="text-sm text-gray-600 dark:text-gray-300">Rating: {{ number_format($product->average_rating,1) }} ({{ $product->total_reviews }})</div>
        <div class="text-sm text-gray-600 dark:text-gray-300">Toko: <a href="{{ route('stores.show', $product->seller->id) }}" class="underline">{{ $product->seller->store_name }}</a></div>
        <div class="text-sm text-gray-600 dark:text-gray-300">Lokasi: {{ $product->seller->pic_city ?? '-' }}, {{ $product->seller->pic_province ?? '-' }}</div>
    </div>
</div>
