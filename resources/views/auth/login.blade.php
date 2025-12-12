<x-guest-layout>
    <section class="px-4 py-12 mx-auto max-w-7xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <!-- Left: Marketing / Hero -->
            <div class="order-2 lg:order-1 animate-fade-up">
                <div class="glass-card rounded-xl p-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary-700 dark:text-primary-300">
                        <svg data-lucide="sparkles" class="w-4 h-4"></svg>
                        Marketplace modern untuk belanja & jual produk
                    </span>

                    <h1 class="mt-4 text-3xl lg:text-4xl font-bold hero-title">Temukan produk terbaik dari ribuan penjual</h1>
                    <p class="mt-3 text-gray-600 dark:text-gray-300 hero-subtitle">Harga bersaing, pengiriman cepat, dan dukungan 24/7.</p>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-md bg-primary/10 text-primary-600">
                                <svg data-lucide="shield-check" class="w-5 h-5"></svg>
                            </div>
                            <div>
                                <p class="font-semibold">Pembayaran aman</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Dilindungi sistem escrow & proteksi pembeli.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-md bg-secondary/10 text-secondary-600">
                                <svg data-lucide="truck" class="w-5 h-5"></svg>
                            </div>
                            <div>
                                <p class="font-semibold">Pengiriman cepat</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Terintegrasi kurir terpercaya ke seluruh Indonesia.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="p-2 rounded-md bg-accent/10 text-accent-600">
                                <svg data-lucide="tags" class="w-5 h-5"></svg>
                            </div>
                            <div>
                                <p class="font-semibold">Promo menarik</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Diskon harian & voucher untuk belanja hemat.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4 text-sm">
                        <div class="rounded-lg p-4 border border-gray-200/60 dark:border-gray-700/60">
                            <p class="font-semibold">5.000+ produk</p>
                            <p class="text-gray-600 dark:text-gray-400">Pilihan lengkap dari banyak kategori.</p>
                        </div>
                        <div class="rounded-lg p-4 border border-gray-200/60 dark:border-gray-700/60">
                            <p class="font-semibold">1.200+ toko</p>
                            <p class="text-gray-600 dark:text-gray-400">Penjual terverifikasi & tepercaya.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Login Card -->
            <div class="order-1 lg:order-2 animate-zoom-in">
                <div class="glass-card w-full max-w-md mx-auto p-8">
                    <div class="text-center mb-6">
                        <x-application-logo class="w-12 h-12 mx-auto" />
                        <h2 class="mt-3 text-xl font-semibold">Masuk ke akun</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Nikmati pengalaman belanja terbaik.</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <div class="relative mt-1">
                                <svg data-lucide="mail" class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></svg>
                                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div x-data="{ show: false }">
                            <x-input-label for="password" :value="__('Password')" />
                            <div class="relative mt-1">
                                <svg data-lucide="lock" class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></svg>
                                <x-text-input id="password" class="block w-full pl-10 pr-10" x-bind:type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" />
                                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-300" @click="show = !show" :aria-pressed="show ? 'true' : 'false'">
                                    <svg x-show="!show" data-lucide="eye" class="w-5 h-5"></svg>
                                    <svg x-show="show" data-lucide="eye-off" class="w-5 h-5"></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember + Forgot -->
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-primary-600 shadow-sm focus:ring-primary-500 dark:focus:ring-primary-600 dark:focus:ring-offset-gray-800" name="remember">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-300">{{ __('Remember me') }}</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-sm text-primary-600 hover:text-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 rounded-md" href="{{ route('password.request') }}">
                                    {{ __('Forgot your password?') }}
                                </a>
                            @endif
                        </div>

                        <button class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-secondary-600 hover:from-primary-700 hover:to-secondary-700 text-white px-4 py-2 rounded-md shadow-soft" data-ripple aria-busy="false">
                            <svg data-lucide="log-in" class="w-5 h-5"></svg>
                            <span>{{ __('Log in') }}</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-300">
                        Belum punya akun?
                        <a href="{{ route('seller.register') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Daftar sebagai Penjual</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
