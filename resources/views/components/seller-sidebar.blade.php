<nav class="space-y-2 text-gray-900 dark:text-gray-100">
    @php(
        $linkClasses = 'flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-100 dark:bg-gray-800'
    )
    <a href="{{ route('home') }}" class="{{ $linkClasses }} {{ request()->routeIs('home') ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : '' }}">
        <span>Home</span>
    </a>
    <a href="{{ route('seller.dashboard') }}" class="{{ $linkClasses }} {{ request()->routeIs('seller.dashboard') ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : '' }}">
        <span>Dashboard</span>
    </a>
    <a href="{{ route('seller.products.index') }}" class="{{ $linkClasses }} {{ request()->routeIs('seller.products.*') ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : '' }}">
        <span>Produk Saya</span>
    </a>
    <a href="{{ route('seller.reviews.index') }}" class="{{ $linkClasses }} {{ request()->routeIs('seller.reviews.*') ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : '' }}">
        <span>Reviews</span>
    </a>
    <a href="{{ route('seller.reports.index') }}" class="{{ $linkClasses }} {{ request()->routeIs('seller.reports.*') ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : '' }}">
        <span>Laporan</span>
    </a>
    <a href="{{ route('profile.edit') }}" class="{{ $linkClasses }} {{ request()->routeIs('profile.edit') ? 'bg-gray-100 dark:bg-gray-800 font-semibold' : '' }}">
        <span>Profil Toko</span>
    </a>
</nav>

