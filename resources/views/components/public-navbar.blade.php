<header class="sticky top-0 z-40 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 text-gray-900 dark:text-gray-100">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="Go to homepage">
            <x-application-logo class="w-8 h-8" />
            <span class="font-semibold text-gray-900 dark:text-gray-100">Market Catalog</span>
        </a>
        @if(!request()->routeIs('login', 'register', 'seller.register'))
        <form method="GET" action="{{ route('search') }}" class="hidden md:flex items-center gap-2" aria-label="Site search">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk atau toko" class="border rounded p-2 w-72 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" aria-label="Keyword" />
            <button class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded shadow-soft" aria-busy="false">
                <span>Search</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 21l-4.35-4.35"/><circle cx="10" cy="10" r="7"/></svg>
            </button>
        </form>
        @endif
        <div class="flex items-center gap-4">
            <x-theme-toggle />
            @guest
            <a href="{{ route('login') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Masuk</a>
            <a href="{{ route('seller.register') }}" class="inline-flex items-center gap-1 bg-primary-600 hover:bg-primary-700 text-white px-3 py-1 rounded">Daftar Penjual</a>
            @endguest
            @auth
            @php($u = Auth::user())
            @if($u->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Dashboard</a>
            @elseif($u->isSeller())
            <a href="{{ route('seller.dashboard') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Dashboard</a>
            <!-- Quick links for sellers -->
            <a href="{{ route('seller.products.index') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Produk</a>
            <a href="{{ route('seller.reviews.index') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Reviews</a>
            <a href="{{ route('seller.reports.index') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Laporan</a>
            <a href="{{ route('profile.edit') }}" class="text-gray-900 dark:text-gray-100 hover:underline">Profil Toko</a>
            @else
            <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white">Dashboard</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-gray-900 dark:text-gray-100">Logout</button>
            </form>
            @endauth
        </div>
    </div>
    <div class="md:hidden px-4 pb-3">
        @if(!request()->routeIs('login', 'register', 'seller.register'))
        <form method="GET" action="{{ route('search') }}" class="flex items-center gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk atau toko" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" />
            <button class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded shadow-soft" aria-busy="false">
                <span>Search</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 21l-4.35-4.35"/><circle cx="10" cy="10" r="7"/></svg>
            </button>
        </form>
        @endif
    </div>
</header>

