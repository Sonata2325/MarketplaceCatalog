@php($title = 'Admin Dashboard')
@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Active Users</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $userStats['active'] }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Inactive Users</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $userStats['inactive'] }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Categories</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ count($productsByCategory['labels']) }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <div class="text-sm text-gray-900 dark:text-gray-100">Provinces</div>
        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ count($sellersByLocation['labels']) }}</div>
    </div>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Products by Category</h3>
        <div class="h-64 w-full">
            <canvas id="chartProductsByCategory"></canvas>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Sellers by Province</h3>
        <div class="h-64 w-full">
            <canvas id="chartSellersByLocation"></canvas>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow lg:col-span-2 text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">User Growth Trend</h3>
        <div class="h-64 w-full">
            <canvas id="chartGrowth"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@vite(['resources/js/charts.js','resources/js/admin-dashboard.js'])
<script>
  window.__ADMIN_DATA__ = {
    growth: @json($growth),
    productsByCategory: @json($productsByCategory),
    sellersByLocation: @json($sellersByLocation)
  };
</script>
@endsection

