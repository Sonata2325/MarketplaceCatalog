@php($title = 'Seller Dashboard')
@extends('layouts.seller')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Total Products</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $totalProducts }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Total Stock</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $totalStock }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Average Rating</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($avgRating,1) }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Total Reviews</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $totalReviews }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Stock per Product</h3>
        <div class="h-64 overflow-hidden">
            <canvas id="chartSellerStocks" class="w-full h-full"></canvas>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Rating per Product</h3>
        <div class="h-64 overflow-hidden">
            <canvas id="chartSellerRatings" class="w-full h-full"></canvas>
        </div>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 p-4 rounded shadow mt-6 text-gray-900 dark:text-gray-100">
    <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Low Stock Alerts</h3>
    @if(empty($lowStock))
        <div class="text-sm text-gray-900 dark:text-gray-100">No low stock products.</div>
    @else
    <ul class="list-disc pl-5">
        @foreach($lowStock as $p)
            <li class="text-gray-900 dark:text-gray-100">{{ $p['name'] }} — Stock: {{ $p['stock'] }}</li>
        @endforeach
    </ul>
    @endif
</div>

<div class="mt-6">
    <a href="{{ route('seller.products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">Add Product</a>
    <a href="{{ route('seller.products.index') }}" class="ml-2 bg-blue-600 text-white px-4 py-2 rounded">View All Products</a>
    <a href="{{ route('seller.reviews.index') }}" class="ml-2 bg-indigo-600 text-white px-4 py-2 rounded">View Reviews</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@vite(['resources/js/charts.js','resources/js/seller-dashboard.js'])
@endsection

