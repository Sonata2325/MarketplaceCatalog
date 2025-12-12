<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Detail Produk</h2></x-slot>
    <div class="py-6 max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach($product->images as $img)
                        @if($img->full_url)
                            <img src="{{ $img->full_url }}" class="h-32 w-full object-cover"/>
                        @else
                            <div class="h-32 bg-gray-200"></div>
                        @endif
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-semibold">{{ $product->name }}</h3>
                <div class="text-gray-600 dark:text-gray-400">Kategori: {{ $product->category?->name }}</div>
                <div class="mt-2 text-gray-900 dark:text-gray-100">Harga: Rp {{ number_format($product->price,0,',','.') }}</div>
                <div class="text-gray-900 dark:text-gray-100">Stok: {{ $product->stock }}</div>
                <div class="text-gray-900 dark:text-gray-100">Berat: {{ $product->weight }} gram</div>
                <div class="text-gray-900 dark:text-gray-100">Kondisi: {{ $product->condition==='new' ? 'Baru' : 'Bekas' }}</div>
                <div class="text-gray-600 dark:text-gray-400">Views: {{ $product->view_count }} | Sold: {{ $product->sold_count }}</div>
                <div class="mt-4 prose dark:prose-invert max-w-none text-gray-900 dark:text-gray-100">{!! nl2br(e($product->description)) !!}</div>
                <div class="mt-4 text-gray-900 dark:text-gray-100">Rating Rata-rata: {{ number_format($product->average_rating,1) }} ({{ $product->total_reviews }} ulasan)</div>
            </div>
        </div>
    </div>
</x-app-layout>