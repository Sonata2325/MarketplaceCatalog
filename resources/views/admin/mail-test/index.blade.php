@extends('layouts.admin')

@section('content')
<h2 class="text-xl font-semibold mb-4">Uji Kirim Email</h2>
@if(session('status'))
<div class="mb-4 text-green-700">{{ session('status') }}</div>
@endif

<div class="bg-white dark:bg-gray-800 p-4 rounded shadow mb-6 text-gray-900 dark:text-gray-100">
    <h3 class="font-semibold mb-2">Konfigurasi Saat Ini</h3>
    <div class="text-sm">Mailer: {{ $config['mailer'] }}</div>
    <div class="text-sm">Host: {{ $config['host'] }} | Port: {{ $config['port'] }}</div>
    <div class="text-sm">From: {{ $config['from'] }}</div>
</div>

<div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
    <h3 class="font-semibold mb-2">Kirim Email Uji</h3>
    <form method="POST" action="{{ route('admin.mail.test.send') }}" class="space-y-3">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block">Kirim ke</label>
                <input name="to" type="email" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" placeholder="contoh: user@example.com" value="{{ old('to') }}">
                @error('to')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block">Subjek</label>
                <input name="subject" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('subject','Tes Marketplace') }}">
                @error('subject')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>
        </div>
        <div>
            <label class="block">Pesan</label>
            <textarea name="message" rows="5" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">{{ old('message','Ini adalah email uji dari Marketplace.') }}</textarea>
            @error('message')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Kirim Email</button>
    </form>
</div>
@endsection


