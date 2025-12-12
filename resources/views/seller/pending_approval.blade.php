@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md text-center">
        <div>
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 dark:bg-yellow-900/30 mb-4">
                <svg class="h-8 w-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white">
                Menunggu Verifikasi
            </h2>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-300">
                Terima kasih telah mendaftar sebagai Seller.
            </p>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Data Anda saat ini sedang ditinjau oleh tim Admin kami. Mohon menunggu proses verifikasi.
            </p>
        </div>
        
        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <h3 class="text-md font-medium text-gray-900 dark:text-white mb-2">Apa yang terjadi selanjutnya?</h3>
            <ul class="text-left text-sm text-gray-600 dark:text-gray-400 space-y-3 list-disc list-inside px-4">
                <li>Admin akan memeriksa kelengkapan data dan dokumen Anda.</li>
                <li>Jika <strong>disetujui</strong>, akun Anda akan aktif dan Anda akan menerima email notifikasi. Anda dapat langsung berjualan.</li>
                <li>Jika <strong>ditolak</strong>, Anda akan menerima email notifikasi beserta alasannya. Akun Anda akan dihapus agar Anda dapat mendaftar ulang dengan data yang benar.</li>
            </ul>
        </div>

        <div class="mt-6">
            <a href="{{ route('home') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500">
                &larr; Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</div>
@endsection
