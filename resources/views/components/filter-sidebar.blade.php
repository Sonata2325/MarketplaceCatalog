@props(['categories' => [], 'priceRanges' => [], 'provinces' => [], 'cities' => []])
<aside class="space-y-4">
    <form method="GET" class="space-y-4">
        <div>
            <h4 class="font-semibold">Kategori</h4>
            <select name="category" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua</option>
                @foreach($categories as $c)
                    <option value="{{ $c->slug }}" @selected(request('category')==$c->slug)>{{ $c->name }}</option>
                    @foreach($c->children as $ch)
                        <option value="{{ $ch->slug }}" @selected(request('category')==$ch->slug)>&nbsp;&nbsp;— {{ $ch->name }}</option>
                    @endforeach
                @endforeach
            </select>
        </div>

        <div>
            <h4 class="font-semibold">Lokasi</h4>
            <select id="filter-province" name="province" class="w-full border rounded p-2 mb-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua Provinsi</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov }}" @selected(request('province')==$prov)>{{ $prov }}</option>
                @endforeach
            </select>
            <select id="filter-city" name="city" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100" @if(!request('province')) disabled @endif>
                <option value="">Semua Kota</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}" @selected(request('city')==$city)>{{ $city }}</option>
                @endforeach
            </select>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const provinceSelect = document.getElementById('filter-province');
                const citySelect = document.getElementById('filter-city');
                const initialCity = "{{ request('city') }}";

                provinceSelect.addEventListener('change', function() {
                    const province = this.value;
                    citySelect.innerHTML = '<option value="">Semua Kota</option>';
                    
                    if (!province) {
                        citySelect.disabled = true;
                        return;
                    }

                    citySelect.disabled = true;
                    
                    fetch(`{{ route('api.locations.cities') }}?province=${encodeURIComponent(province)}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(city => {
                                const option = document.createElement('option');
                                option.value = city;
                                option.textContent = city;
                                if (city === initialCity && province === "{{ request('province') }}") {
                                    option.selected = true;
                                }
                                citySelect.appendChild(option);
                            });
                            citySelect.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error fetching cities:', error);
                            citySelect.disabled = false;
                        });
                });

                // Trigger change if province is already selected (to ensure correct state, although server-side render handles initial population, the JS logic needs to be aware for subsequent changes)
                // Actually, if server-side populated, we don't need to trigger change immediately unless we want to refresh via JS, but server side is better.
                // However, if the user changes province, we must clear cities.
            });
        </script>

        <div>
            <h4 class="font-semibold">Harga</h4>
            <div class="grid grid-cols-2 gap-2">
                <input name="price_min" value="{{ request('price_min') }}" placeholder="Min" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                <input name="price_max" value="{{ request('price_max') }}" placeholder="Max" class="border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
            </div>
            <div class="mt-2">
                @foreach($priceRanges as $r)
                    <a href="?price_min={{ $r['min'] }}&price_max={{ $r['max'] }}" class="inline-block text-sm bg-gray-100 dark:bg-gray-800 rounded px-2 py-1 mr-1 mb-1 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700 transition">{{ $r['label'] }}</a>
                @endforeach
            </div>
        </div>

        <div>
            <h4 class="font-semibold">Kondisi</h4>
            <select name="condition" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua</option>
                <option value="new" @selected(request('condition')==='new')>Baru</option>
                <option value="used" @selected(request('condition')==='used')>Bekas</option>
            </select>
        </div>

        <div>
            <h4 class="font-semibold">Urutkan</h4>
            <select name="sort" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Default</option>
                <option value="newest" @selected(request('sort')==='newest')>Terbaru</option>
                <option value="price_low_high" @selected(request('sort')==='price_low_high')>Harga Termurah</option>
                <option value="price_high_low" @selected(request('sort')==='price_high_low')>Harga Termahal</option>
                <option value="popular" @selected(request('sort')==='popular')>Terpopuler</option>
                <option value="best_rating" @selected(request('sort')==='best_rating')>Rating Terbaik</option>
            </select>
        </div>

        <div>
            <button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded w-full shadow-soft">Terapkan Filter</button>
        </div>
    </form>
</aside>
