@props([
    'title' => 'Tidak ada data',
    'description' => 'Coba ubah filter atau pencarian.',
    'actionLabel' => null,
    'actionHref' => null,
])
<div class="glass-card p-8 text-center max-w-md mx-auto" data-aos="fade-up">
    <div class="mx-auto w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center soft-hover">
        <svg data-lucide="search-x" class="w-8 h-8"></svg>
    </div>
    <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h3>
    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $description }}</p>
    @if($actionLabel && $actionHref)
        <a href="{{ $actionHref }}" class="mt-6 inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-md shadow-soft" data-ripple>
            <span>{{ $actionLabel }}</span>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
        </a>
    @endif
</div>
