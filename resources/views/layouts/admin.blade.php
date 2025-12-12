<x-app-layout>
    <div class="min-h-screen bg-white dark:bg-gray-900">
        <div class="flex">
            <aside class="w-64 bg-gray-100 dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 min-h-screen p-4 text-gray-900 dark:text-gray-100">
                <div class="font-bold mb-4 text-gray-900 dark:text-gray-100">Admin</div>
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="block text-gray-900 dark:text-gray-100">Dashboard</a>
                    <a href="{{ route('admin.sellers.index') }}" class="block text-gray-900 dark:text-gray-100">Kelola Penjual</a>
                    <a href="#" class="block text-gray-900 dark:text-gray-100">Kelola Kategori</a>
                    <a href="#" class="block text-gray-900 dark:text-gray-100">Laporan</a>
                    <a href="#" class="block text-gray-900 dark:text-gray-100">Settings</a>
                </nav>
            </aside>
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</x-app-layout>

