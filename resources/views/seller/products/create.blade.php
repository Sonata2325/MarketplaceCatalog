<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Tambah Produk</h2></x-slot>
    <div class="py-6 max-w-4xl mx-auto">
        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if(session('status'))<div class="text-green-700 dark:text-green-400">{{ session('status') }}</div>@endif

            <div>
                <h3 class="font-semibold">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label>Nama</label>
                        <input name="name" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('name') }}">
                        @error('name')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label>Kategori</label>
                        <select name="category_id" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label>Kondisi</label>
                        <select name="condition" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                            <option value="new">Baru</option>
                            <option value="used">Bekas</option>
                        </select>
                        @error('condition')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Deskripsi</h3>
                <textarea id="description" name="description" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" rows="8" placeholder="Tuliskan detail produk, spesifikasi, dan informasi penting lainnya.">{{ old('description') }}</textarea>
                <div class="text-xs text-gray-600 dark:text-gray-300 mt-1">Maksimal 2000 karakter.</div>
                <div id="desc-count" class="text-xs text-gray-600 dark:text-gray-300 mt-1"></div>
                @error('description')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
            </div>

            <div>
                <h3 class="font-semibold">Harga & Stok</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                    <div>
                        <label>Harga</label>
                        <input name="price" type="number" step="0.01" min="0" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('price') }}">
                        @error('price')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label>Stok</label>
                        <input name="stock" type="number" min="0" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('stock') }}">
                        @error('stock')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Pengiriman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label>Berat (gram)</label>
                        <input name="weight" type="number" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('weight') }}">
                        @error('weight')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label>SKU (opsional)</label>
                        <input name="sku" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('sku') }}">
                        @error('sku')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Gambar Produk</h3>
                <input name="images[]" type="file" multiple accept=".jpg,.jpeg,.png" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                @error('images')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
                @error('images.*')<div class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>@enderror
            </div>

            <div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Produk</button>
            </div>
        </form>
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


