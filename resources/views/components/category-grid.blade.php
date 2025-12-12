@props(['categories'])
<section class="max-w-7xl mx-auto px-4 py-8">
    <h2 class="font-semibold text-lg mb-4 text-gray-900 dark:text-gray-100">Kategori Populer</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="bg-white dark:bg-gray-800 border dark:border-gray-700 rounded p-3 text-center hover:shadow" aria-label="Kategori {{ $category->name }}">
                <img src="{{ $category->icon_url }}" alt="Ikon {{ $category->name }}" class="h-10 w-10 mx-auto rounded object-cover" loading="lazy" width="40" height="40">
                <div class="mt-2 text-sm text-gray-700 dark:text-gray-200">{{ $category->name }}</div>
            </a>
        @endforeach
    </div>
</section>
