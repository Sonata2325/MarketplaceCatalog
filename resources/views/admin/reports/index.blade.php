@extends('layouts.admin')

@section('content')
<h2 class="text-xl font-semibold mb-4">Admin Reports</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold">Daftar Penjual</h3>
        <form method="GET" action="{{ route('admin.reports.sellers') }}" class="space-y-2 mt-2">
            <select name="status" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                <option value="">Semua</option>
                <option value="active">Aktif</option>
                <option value="inactive">Tidak Aktif</option>
            </select>
            <select id="admin-report-province" name="province" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua Provinsi</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov }}">{{ $prov }}</option>
                @endforeach
            </select>
            <select id="admin-report-city" name="city" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100" disabled>
                <option value="">Semua Kota</option>
                @foreach($cities as $c)
                    <option value="{{ $c }}">{{ $c }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="text-sm text-gray-600 dark:text-gray-400 block mb-1">Dari Tanggal</label>
                    <input type="date" name="from" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500"/>
                </div>
                <div>
                    <label class="text-sm text-gray-600 dark:text-gray-400 block mb-1">Sampai Tanggal</label>
                    <input type="date" name="to" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500"/>
                </div>
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Generate PDF</button>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold">Penjual per Lokasi</h3>
        <form method="GET" action="{{ route('admin.reports.sellers-location') }}" class="space-y-2 mt-2">
            <select name="province" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua Provinsi</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov }}">{{ $prov }}</option>
                @endforeach
            </select>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Generate PDF</button>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow text-gray-900 dark:text-gray-100">
        <h3 class="font-semibold">Produk & Rating</h3>
        <form method="GET" action="{{ route('admin.reports.products-rating') }}" class="space-y-2 mt-2">
            <select name="category" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select id="product-rating-province" name="province" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                <option value="">Semua Provinsi</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov }}">{{ $prov }}</option>
                @endforeach
            </select>
            <select id="product-rating-city" name="city" class="border rounded p-2 w-full border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100" disabled>
                <option value="">Semua Kota</option>
                @foreach($cities as $c)
                    <option value="{{ $c }}">{{ $c }}</option>
                @endforeach
            </select>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Generate PDF</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to setup dependent dropdowns
        function setupDependentDropdowns(provinceId, cityId) {
            const provinceSelect = document.getElementById(provinceId);
            const citySelect = document.getElementById(cityId);
            
            if (provinceSelect && citySelect) {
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
                                citySelect.appendChild(option);
                            });
                            citySelect.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error fetching cities:', error);
                            citySelect.disabled = false;
                        });
                });
            }
        }

        // Setup for "Daftar Penjual" report
        setupDependentDropdowns('admin-report-province', 'admin-report-city');

        // Setup for "Produk & Rating" report
        setupDependentDropdowns('product-rating-province', 'product-rating-city');
    });
</script>
@endsection


