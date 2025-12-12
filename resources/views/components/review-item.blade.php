@props(['review'])
<div class="border-b dark:border-gray-800 py-3">
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-700 dark:text-gray-300">
            {{ $review->isGuest() ? $review->guest_name : ($review->user->name ?? 'Pengguna') }} • {{ $review->created_at->format('d M Y') }}
        </div>
        <div class="text-yellow-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5-$review->rating) }}</div>
    </div>
    @if($review->comment)
        <div class="mt-1 text-gray-900 dark:text-gray-100">{{ $review->comment }}</div>
    @endif
    <div class="mt-2 flex items-center gap-3 text-sm">
        @auth
            <form method="POST" action="{{ route('reviews.helpful', $review) }}">
                @csrf
                <button class="text-gray-700 dark:text-gray-300">👍 Apakah review ini membantu? ({{ $review->helpful_count }})</button>
            </form>
        @else
            <div class="text-gray-600 dark:text-gray-300">👍 {{ $review->helpful_count }} • <a href="{{ route('login') }}" class="underline">Login</a> untuk menandai helpful</div>
        @endauth
        @if(auth()->id() === $review->user_id)
            <form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Hapus review?')">
                @csrf @method('DELETE')
                <button class="text-red-600">Hapus</button>
            </form>
        @endif
    </div>
</div>
