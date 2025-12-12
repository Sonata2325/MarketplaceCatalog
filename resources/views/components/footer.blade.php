<footer class="mt-10 border-t bg-white dark:bg-gray-900 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-gray-700 dark:text-gray-300">
        <div>
            <div class="font-semibold mb-2">Tentang</div>
            <ul class="space-y-1">
                <li><a href="#" class="hover:underline">About</a></li>
                <li><a href="#" class="hover:underline">Contact</a></li>
                <li><a href="#" class="hover:underline">Terms</a></li>
                <li><a href="#" class="hover:underline">Privacy</a></li>
            </ul>
        </div>
        <div>
            <div class="font-semibold mb-2">Sosial</div>
            <ul class="space-y-1">
                <li><a href="#" aria-label="Follow on Twitter" class="hover:underline">Twitter</a></li>
                <li><a href="#" aria-label="Follow on Instagram" class="hover:underline">Instagram</a></li>
                <li><a href="#" aria-label="Follow on Facebook" class="hover:underline">Facebook</a></li>
            </ul>
        </div>
        <div class="md:text-right">
            <div>&copy; {{ date('Y') }} {{ config('app.name', 'Marketplace') }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Crafted with Tailwind CSS</div>
        </div>
    </div>
</footer>
