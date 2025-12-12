<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                    <h3 class="text-2xl font-bold mb-4">Pendaftaran Berhasil!</h3>
                    <p class="mb-4">Akun Anda sedang dalam proses verifikasi oleh Admin.</p>
                    <p class="mb-4">Silakan cek email Anda secara berkala untuk informasi lebih lanjut.</p>
                    <p class="text-sm text-gray-500">Anda belum dapat mengakses fitur penjual sampai akun Anda disetujui.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
