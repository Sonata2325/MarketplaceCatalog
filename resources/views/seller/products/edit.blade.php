<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Produk</h2></x-slot>
    <div class="py-6 max-w-4xl mx-auto">
        <form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            @if(session('status'))<div class="text-green-700 dark:text-green-400">{{ session('status') }}</div>@endif

            <div>
                <h3 class="font-semibold">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label>Nama</label>
                        <input name="name" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('name', $product->name) }}">
                    </div>
                    <div>
                        <label>Kategori</label>
                        <select name="category_id" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected($product->category_id==$c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Kondisi</label>
                        <select name="condition" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                            <option value="new" @selected($product->condition==='new')>Baru</option>
                            <option value="used" @selected($product->condition==='used')>Bekas</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Deskripsi</h3>
                <textarea id="description" name="description" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" rows="8" placeholder="Tuliskan detail produk, spesifikasi, dan informasi penting lainnya.">{{ old('description', $product->description) }}</textarea>
                <div id="desc-count" class="text-xs text-gray-600 dark:text-gray-300 mt-1"></div>
            </div>

            <div>
                <h3 class="font-semibold">Harga & Stok</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                    <div>
                        <label>Harga</label>
                        <input name="price" type="number" step="0.01" min="0" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('price', $product->price) }}">
                    </div>
                    <div>
                        <label>Stok</label>
                        <input name="stock" type="number" min="0" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('stock', $product->stock) }}">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Pengiriman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label>Berat (gram)</label>
                        <input name="weight" type="number" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('weight', $product->weight) }}">
                    </div>
                    <div>
                        <label>SKU (opsional)</label>
                        <input name="sku" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('sku', $product->sku) }}">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Gambar Baru</h3>
                <input name="images[]" type="file" multiple accept=".jpg,.jpeg,.png" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
            </div>

            <div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
            </div>
        </form>

        <div class="mt-8">
            <h3 class="font-semibold">Gambar Saat Ini</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                @foreach($product->images as $image)
                    <div class="border p-2">
                        @if($image->full_url)
                            <img src="{{ $image->full_url }}" class="h-32 w-full object-cover"/>
                        @else
                            <div class="h-32 bg-gray-200"></div>
                        @endif
                        <div class="flex gap-2 mt-2">
                            <form method="POST" action="{{ route('seller.product-images.destroy', $image) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600 dark:text-red-400">Delete</button>
                            </form>
                            <form method="POST" action="{{ route('seller.product-images.set-primary', $image) }}">
                                @csrf
                                <button class="text-indigo-600 dark:text-indigo-400">Set Primary</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        (function(){
            const ta = document.getElementById('description');
            const count = document.getElementById('desc-count');
            const update = () => { count.textContent = `Jumlah karakter: ${ta.value.length}`; };
            ta.addEventListener('input', ()=>{ ta.style.height='auto'; ta.style.height = (ta.scrollHeight+2)+'px'; update(); });
            update();
        })();
    </script>
</x-app-layout>


