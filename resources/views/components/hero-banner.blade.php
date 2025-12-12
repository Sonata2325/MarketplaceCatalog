<section class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto px-4 py-10 text-center">
        <h1 class="text-2xl md:text-3xl font-bold mb-3 text-gray-900 dark:text-gray-100">Temukan Produk Terbaik</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-6">Cari jutaan produk dari ribuan penjual terpercaya.</p>
        <form method="GET" action="{{ route('search') }}" class="max-w-2xl mx-auto flex items-center gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk atau toko" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" aria-label="Keyword" />
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">Search</button>
        </form>
    </div>
</section>

