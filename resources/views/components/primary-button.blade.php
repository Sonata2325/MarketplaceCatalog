<button {{ $attributes->merge(['type' => 'submit', 'class' => 'group inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 border border-transparent rounded-md font-semibold text-sm text-white tracking-wide focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-60 disabled:pointer-events-none transition-colors']) }} aria-busy="false">
    <span class="inline-block">{{ $slot }}</span>
    <svg class="hidden group-aria-[busy=true]:inline-block w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
    </svg>
</button>
