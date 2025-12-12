@extends('layouts.seller')

@section('content')
<h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Seller Reports</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold">Laporan Stok Produk</h3>
        <a href="{{ route('seller.reports.product-stock') }}" class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded">Generate & Download PDF</a>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold">Produk berdasarkan Rating</h3>
        <a href="{{ route('seller.reports.product-rating') }}" class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded">Generate & Download PDF</a>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold">Laporan Stok Rendah (<2)</h3>
        <a href="{{ route('seller.reports.low-stock') }}" class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded">Generate & Download PDF</a>
    </div>
</div>
@endsection

