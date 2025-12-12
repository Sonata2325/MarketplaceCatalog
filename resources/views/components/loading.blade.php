@props([
    'message' => null,
    'size' => 'md', // xs|sm|md|lg
])
<div class="flex items-center gap-3" role="status" aria-live="polite">
    <div class="relative" aria-hidden="true">
        <div class="rounded-full border-4 border-gray-200 dark:border-gray-700 border-t-primary-500 animate-spin"
             style="width: {{ ['xs'=>16,'sm'=>20,'md'=>24,'lg'=>32][$size] ?? 24 }}px; height: {{ ['xs'=>16,'sm'=>20,'md'=>24,'lg'=>32][$size] ?? 24 }}px;"></div>
    </div>
    @if($message)
        <span class="text-sm text-gray-600 dark:text-gray-300">{{ $message }}</span>
    @endif
</div>
