@extends('layouts.seller')

@section('content')
    <div class="py-2">
        <div class="mb-4 flex items-center justify-between text-gray-900 dark:text-gray-100">
            <h2 class="font-semibold text-xl">Produk Saya</h2>
            <a href="{{ route('seller.products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">Tambah Produk Baru</a>
        </div>
        <div class="mb-4 flex items-center gap-2">
            <form action="{{ route('seller.products.index') }}" method="GET" class="flex items-center gap-2 text-gray-900 dark:text-gray-100">
                <select name="category" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('status')==='1')>Aktif</option>
                    <option value="0" @selected(request('status')==='0')>Nonaktif</option>
                </select>
                <select name="sort" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                    <option value="newest" @selected(request('sort')=='newest')>Terbaru</option>
                    <option value="oldest" @selected(request('sort')=='oldest')>Terlama</option>
                    <option value="price_asc" @selected(request('sort')=='price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(request('sort')=='price_desc')>Harga Tertinggi</option>
                    <option value="stock_asc" @selected(request('sort')=='stock_asc')>Stok Terendah</option>
                    <option value="stock_desc" @selected(request('sort')=='stock_desc')>Stok Tertinggi</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" placeholder="Cari nama produk">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
            </form>
        </div>
        @if(session('status'))<div class="mb-4 text-green-700">{{ session('status') }}</div>@endif
        <div class="overflow-x-auto bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow rounded">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700">
                        <th class="p-2">Image</th>
                        <th class="p-2">Nama</th>
                        <th class="p-2">Kategori</th>
                        <th class="p-2">Harga</th>
                        <th class="p-2">Stok</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr class="border-b">
                            <td class="p-2">
                                @php($img = $p->primary_image)
                                @if($img && $img->full_url)
                                    <img src="{{ $img->full_url }}" class="h-12 w-12 object-cover"/>
                                @else
                                    <div class="h-12 w-12 bg-gray-200"></div>
                                @endif
                            </td>
                            <td class="p-2">{{ $p->name }}</td>
                            <td class="p-2">{{ $p->category?->name }}</td>
                            <td class="p-2">Rp {{ number_format($p->price,0,',','.') }}</td>
                            <td class="p-2">{{ $p->stock }}</td>
                            <td class="p-2">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="p-2 flex gap-2">
                                <a href="{{ route('seller.products.show', $p) }}" class="text-blue-600">Detail</a>
                                <a href="{{ route('seller.products.edit', $p) }}" class="text-indigo-600">Edit</a>
                                <form method="POST" action="{{ route('seller.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                                <form method="POST" action="{{ route('seller.products.toggle-status', $p) }}">
                                    @csrf
                                    <button class="text-gray-700">Toggle</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    </div>
@endsection


