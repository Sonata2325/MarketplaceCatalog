@props(['message' => session('status')])
@if($message)
<div x-data="{ open: true }" x-show="open" x-transition class="fixed top-4 right-4 z-50">
    <div class="pointer-events-auto rounded-md bg-white dark:bg-gray-800 shadow-soft border border-gray-200 dark:border-gray-700 px-4 py-3 flex items-center gap-3" role="status" aria-live="polite">
        <svg class="w-5 h-5 text-primary-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 9v4m0 4h.01M12 3l9.5 16.5H2.5L12 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <div class="text-sm text-gray-800 dark:text-gray-100">{{ $message }}</div>
        <button type="button" @click="open=false" class="ms-2 text-gray-500 hover:text-gray-700 dark:text-gray-300 dark:hover:text-gray-100" aria-label="Close">
            ✕
        </button>
    </div>
    <script>setTimeout(()=>{try{document.querySelector('[x-data]')?.__x.$data.open=false}catch(e){}}</script>
</div>
@endif

