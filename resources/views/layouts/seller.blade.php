<x-app-layout>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <div class="flex">
            <aside class="w-64 bg-white dark:bg-gray-800 border-r min-h-screen p-4 text-gray-900 dark:text-gray-100">
                <div class="font-bold mb-4 text-gray-900 dark:text-gray-100">Seller</div>
                <x-seller-sidebar />
            </aside>
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</x-app-layout>

