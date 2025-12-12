<x-guest-layout>
    <div class="max-w-lg mx-auto py-12 text-center">
        <h1 class="text-2xl font-semibold mb-4">Cek Email untuk Verifikasi</h1>
        <p class="mb-6">Kami telah mengirimkan email verifikasi ke alamat Anda. Silakan cek inbox atau folder spam.</p>
        <form method="POST" action="{{ route('seller.resend-verification') }}" class="inline-block">
            @csrf
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Kirim Ulang Email Verifikasi</button>
        </form>
        <div class="mt-6 text-sm text-gray-600 dark:text-gray-400">Link verifikasi akan kadaluarsa dalam 24 jam.</div>

        <div class="mt-6">
            <span id="countdown" class="text-gray-700 dark:text-gray-300"></span>
        </div>
    </div>

    <script>
        // 5 minute countdown
        let seconds = 5 * 60;
        const el = document.getElementById('countdown');
        function tick() {
            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            el.textContent = `Kirim ulang tersedia dalam ${m}:${String(s).padStart(2,'0')}`;
            if (seconds > 0) seconds--;
        }
        setInterval(tick, 1000); tick();
    </script>
</x-guest-layout>