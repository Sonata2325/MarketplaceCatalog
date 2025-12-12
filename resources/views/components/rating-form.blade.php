@props(['product'])
@auth
    @php($already = \App\Models\RatingComment::where('product_id', $product->id)->where('user_id', auth()->id())->exists())
    @if(!$already)
    <form method="POST" action="{{ route('reviews.store', $product) }}" class="space-y-3">
        @csrf
        <div class="flex items-center gap-2">
            <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', 5) }}">
            <div id="star-rating" class="flex gap-1">
                @for($i=1;$i<=5;$i++)
                    <button type="button" data-star="{{ $i }}" class="text-yellow-500">★</button>
                @endfor
            </div>
            <span class="text-sm text-gray-600 dark:text-gray-300">Pilih rating (1-5)</span>
        </div>
        <div>
            <textarea name="comment" rows="4" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" placeholder="Tulis komentar (optional)">{{ old('comment') }}</textarea>
            @error('comment')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            @error('rating')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Asal Provinsi</label>
            <select name="province" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 province-select">
                <option value="">Pilih Provinsi</option>
            </select>
            @error('province')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded shadow-soft">Kirim Review</button>
    </form>
    @else
        <div class="text-sm text-gray-600">Anda sudah memberikan review untuk produk ini.</div>
    @endif
@else
    <form method="POST" action="{{ route('reviews.store-guest', $product) }}" class="space-y-3">
        @csrf
        <div class="flex items-center gap-2">
            <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', 5) }}">
            <div id="star-rating" class="flex gap-1">
                @for($i=1;$i<=5;$i++)
                    <button type="button" data-star="{{ $i }}" class="text-yellow-500">★</button>
                @endfor
            </div>
            <span class="text-sm text-gray-600 dark:text-gray-300">Pilih rating (1-5)</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <input type="text" name="guest_name" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" placeholder="Nama" value="{{ old('guest_name') }}">
                @error('guest_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>
            <div>
                <input type="email" name="guest_email" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" placeholder="Email" value="{{ old('guest_email') }}">
                @error('guest_email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>
        </div>
        <div>
            <textarea name="comment" rows="4" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" placeholder="Tulis komentar (optional)">{{ old('comment') }}</textarea>
            @error('comment')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            @error('rating')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Asal Provinsi</label>
            <select name="province" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 province-select">
                <option value="">Pilih Provinsi</option>
            </select>
            @error('province')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="text-sm text-gray-600 dark:text-gray-300">Review tamu akan dikirim langsung tanpa aktivasi.</div>
        <button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded shadow-soft">Kirim Review</button>
    </form>
@endauth

<script>
    (function(){
        const container = document.getElementById('star-rating');
        if(!container) return;
        const input = document.getElementById('rating-value');
        
        // Handle star rating
        container.querySelectorAll('[data-star]').forEach(btn=>{
            btn.addEventListener('click',()=>{
                input.value = btn.dataset.star;
                container.querySelectorAll('[data-star]').forEach(b=>{
                    b.style.opacity = Number(b.dataset.star) <= Number(input.value) ? 1 : 0.3;
                });
            });
        });

        // Handle provinces population
        const provinces = [
            "Aceh", "Sumatera Utara", "Sumatera Barat", "Riau", "Kepulauan Riau", "Jambi", "Sumatera Selatan", "Kepulauan Bangka Belitung", "Bengkulu", "Lampung",
            "DKI Jakarta", "Jawa Barat", "Banten", "Jawa Tengah", "DI Yogyakarta", "Jawa Timur",
            "Bali", "Nusa Tenggara Barat", "Nusa Tenggara Timur",
            "Kalimantan Barat", "Kalimantan Tengah", "Kalimantan Selatan", "Kalimantan Timur", "Kalimantan Utara",
            "Sulawesi Utara", "Gorontalo", "Sulawesi Tengah", "Sulawesi Barat", "Sulawesi Selatan", "Sulawesi Tenggara",
            "Maluku", "Maluku Utara",
            "Papua Barat", "Papua", "Papua Tengah", "Papua Pegunungan", "Papua Selatan", "Papua Barat Daya"
        ].sort();

        document.querySelectorAll('.province-select').forEach(sel => {
            // Keep existing options (like 'Pilih Provinsi')
            // Add new options
            provinces.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.textContent = p;
                sel.appendChild(opt);
            });
        });
    })();
</script>