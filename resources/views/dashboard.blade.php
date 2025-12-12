<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ "You're logged in!" }}
                    @php($u = Auth::user())
                    @if(!$u->isSeller())
                        <div class="mt-4 p-4 rounded border border-primary-200 bg-primary/5 text-gray-900 dark:text-gray-100">
                            Ingin jualan di Marketplace? 
                            <a href="{{ route('seller.register') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Daftar sebagai Penjual</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

