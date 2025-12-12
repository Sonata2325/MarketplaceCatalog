@extends('layouts.admin')

@section('content')
<h2 class="text-xl font-semibold mb-4">Verifikasi Seller</h2>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2">Data Seller Belum Verifikasi</h3>
        <ul class="space-y-2">
            @forelse($pending as $s)
                <li class="flex justify-between items-center p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded transition-colors">
                    <div>
                        <div class="font-medium">{{ $s->store_name }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $s->pic_city ?? '-' }}, {{ $s->pic_province ?? '-' }}</div>
                    </div>
                    <a href="{{ route('admin.sellers.show',$s) }}" class="text-sm bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition-colors shadow-sm">Review</a>
                </li>
            @empty
                <li>Tidak ada pengajuan.</li>
            @endforelse
        </ul>
        <div class="mt-3">{{ $pending->links() }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2">Approved</h3>
        <ul class="space-y-2">
            @forelse($approved as $s)
                <li class="flex justify-between items-center p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded transition-colors">
                    <span>{{ $s->store_name }} — Aktif</span>
                    <a href="{{ route('admin.sellers.show',$s) }}" class="text-sm bg-gray-100 text-gray-700 px-3 py-1 rounded hover:bg-gray-200 transition-colors shadow-sm border border-gray-300">Detail</a>
                </li>
            @empty
                <li>Belum ada.</li>
            @endforelse
        </ul>
        <div class="mt-3">{{ $approved->links() }}</div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold mb-2">Rejected</h3>
        <ul class="space-y-2">
            @forelse($rejected as $s)
                <li>{{ $s->store_name }} — {{ $s->rejection_reason }}</li>
            @empty
                <li>Tidak ada.</li>
            @endforelse
        </ul>
        <div class="mt-3">{{ $rejected->links() }}</div>
    </div>
@endsection


