@php($title = 'Registrasi Seller')
<x-guest-layout>
    <div class="max-w-3xl mx-auto py-8">
        <div class="glass-card p-6 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <h1 class="text-2xl font-semibold mb-6">Registrasi Seller</h1>
        <div id="form-errors" class="mb-4 text-red-600 text-sm"></div>
        @if(session('status'))
            <div class="mb-4 text-green-700">{{ session('status') }}</div>
        @endif
        <form id="seller-register-form" method="POST" action="{{ route('seller.register') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
            @csrf

            <div>
                <h2 class="font-semibold">Data User</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block">Nama</label>
                        <input name="name" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('name') }}">
                        @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Email</label>
                        <input name="email" type="email" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('email') }}">
                        @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Password</label>
                        <input name="password" type="password" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                        @error('password')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Konfirmasi Password</label>
                        <input name="password_confirmation" type="password" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-semibold">Data Toko</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block">Nama Toko</label>
                        <input name="store_name" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('store_name') }}">
                        @error('store_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block">Deskripsi Toko</label>
                        <textarea name="store_description" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500">{{ old('store_description') }}</textarea>
                        @error('store_description')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-semibold">Data Kontak</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block">Nomor Telepon PIC</label>
                        <input name="pic_phone" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('pic_phone') }}">
                        @error('pic_phone')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Alamat (Jalan)</label>
                        <input name="pic_street" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('pic_street') }}">
                        @error('pic_street')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">RT</label>
                        <input name="pic_rt" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('pic_rt') }}">
                        @error('pic_rt')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">RW</label>
                        <input name="pic_rw" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('pic_rw') }}">
                        @error('pic_rw')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block">Kelurahan/Desa</label>
                        <input name="pic_village" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('pic_village') }}">
                        @error('pic_village')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Provinsi</label>
                        <select id="province-select" name="pic_province" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        @error('pic_province')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Kota/Kabupaten</label>
                        <select id="city-select" name="pic_city" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100" disabled>
                            <option value="">Pilih Kota/Kabupaten</option>
                        </select>
                        @error('pic_city')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Kecamatan</label>
                        <select id="district-select" name="pic_district" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100" disabled>
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        @error('pic_district')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Kode Pos</label>
                        <input name="postal_code" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('postal_code') }}">
                        @error('postal_code')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-semibold">Data Identitas</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block">Nomor KTP PIC</label>
                        <input name="pic_ktp_number" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('pic_ktp_number') }}">
                        @error('pic_ktp_number')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Upload KTP (jpg, png, pdf)</label>
                        <input name="pic_ktp_file" type="file" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" accept=".jpg,.png,.pdf" onchange="previewKTP(event)">
                        @error('pic_ktp_file')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                        <div id="ktp-preview" class="mt-2"></div>
                    </div>
                    <div>
                        <label class="block">Foto PIC (opsional)</label>
                        <input name="pic_photo" type="file" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" accept=".jpg,.jpeg,.png">
                        @error('pic_photo')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Nomor NPWP (opsional)</label>
                        <input name="npwp_number" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('npwp_number') }}">
                        @error('npwp_number')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-semibold">Data Bank</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block">Nama Bank</label>
                        <input name="bank_name" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('bank_name') }}">
                        @error('bank_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="block">Nomor Rekening</label>
                        <input name="bank_account_number" type="text" class="w-full border rounded p-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500" value="{{ old('bank_account_number') }}">
                        @error('bank_account_number')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div>
                <button id="submit-btn" type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Daftar sebagai Seller</button>
            </div>
        </form>
        </div>
    </div>

    <script>
        function previewKTP(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('ktp-preview');
            preview.innerHTML = '';
            if (!file) return;
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'max-h-48';
                preview.appendChild(img);
            } else {
                const p = document.createElement('p');
                p.textContent = 'File terpilih: ' + file.name;
                preview.appendChild(p);
            }
        }

        (function(){
            const form = document.getElementById('seller-register-form');
            const submitBtn = document.getElementById('submit-btn');
            const errorsBox = document.getElementById('form-errors');
            form.addEventListener('submit', async function(ev){
                ev.preventDefault();
                errorsBox.textContent = '';
                submitBtn.disabled = true; submitBtn.setAttribute('aria-busy','true');
                try {
                    const fd = new FormData(form);
                    const res = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json' }, body: fd });
                    if (res.ok) {
                        const data = await res.json().catch(()=>({redirect: '{{ route('dashboard') }}'}));
                        window.location.href = data.redirect || '{{ route('dashboard') }}';
                        return;
                    }
                    if (res.status === 422) {
                        const data = await res.json();
                        const errs = data.errors || {};
                        const list = Object.keys(errs).map(k => errs[k].join(' ')).join('\n');
                        errorsBox.textContent = list || 'Mohon periksa kembali input Anda.';
                        return;
                    }
                    errorsBox.textContent = 'Terjadi kesalahan saat mengirim. Coba lagi.';
                } catch (e) {
                    errorsBox.textContent = 'Gagal mengirim formulir. Periksa koneksi Anda.';
                } finally {
                    submitBtn.disabled = false; submitBtn.removeAttribute('aria-busy');
                }
            });
        })();
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const locations = {
                'DKI Jakarta': {
                    'Jakarta Pusat': ['Gambir', 'Tanah Abang', 'Menteng', 'Senen', 'Cempaka Putih'],
                    'Jakarta Selatan': ['Kebayoran Baru', 'Kebayoran Lama', 'Cilandak', 'Pasar Minggu', 'Jagakarsa'],
                    'Jakarta Barat': ['Cengkareng', 'Grogol Petamburan', 'Kalideres', 'Kebon Jeruk', 'Kembangan'],
                    'Jakarta Timur': ['Matraman', 'Pulo Gadung', 'Jatinegara', 'Duren Sawit', 'Kramat Jati'],
                    'Jakarta Utara': ['Penjaringan', 'Tanjung Priok', 'Koja', 'Kelapa Gading', 'Pademangan']
                },
                'Jawa Barat': {
                    'Bandung': ['Andir', 'Astana Anyar', 'Antapani', 'Arcamanik', 'Babakan Ciparay'],
                    'Bekasi': ['Bantar Gebang', 'Bekasi Barat', 'Bekasi Selatan', 'Bekasi Timur', 'Bekasi Utara'],
                    'Bogor': ['Bogor Barat', 'Bogor Selatan', 'Bogor Tengah', 'Bogor Timur', 'Bogor Utara'],
                    'Depok': ['Beji', 'Bojongsari', 'Cilodong', 'Cimanggis', 'Cinere'],
                    'Cirebon': ['Harjamukti', 'Kejaksan', 'Kesambi', 'Lemahwungkuk', 'Pekalipan']
                },
                'Jawa Tengah': {
                    'Semarang': ['Banyumanik', 'Candisari', 'Gajahmungkur', 'Gayamsari', 'Genuk'],
                    'Surakarta': ['Banjarsari', 'Jebres', 'Laweyan', 'Pasar Kliwon', 'Serengan'],
                    'Magelang': ['Magelang Selatan', 'Magelang Tengah', 'Magelang Utara'],
                    'Pekalongan': ['Pekalongan Barat', 'Pekalongan Selatan', 'Pekalongan Timur', 'Pekalongan Utara'],
                    'Tegal': ['Margadana', 'Tegal Barat', 'Tegal Selatan', 'Tegal Timur']
                },
                'Jawa Timur': {
                    'Surabaya': ['Asemrowo', 'Benowo', 'Bubutan', 'Bulak', 'Dukuh Pakis'],
                    'Malang': ['Blimbing', 'Kedungkandang', 'Klojen', 'Lowokwaru', 'Sukun'],
                    'Kediri': ['Kediri', 'Mojoroto', 'Pesantren'],
                    'Madiun': ['Kartoharjo', 'Manguharjo', 'Taman'],
                    'Blitar': ['Kepanjenkidul', 'Sananwetan', 'Sukorejo']
                },
                'Banten': {
                    'Tangerang': ['Batuceper', 'Benda', 'Cibodas', 'Ciledug', 'Cipondoh'],
                    'Serang': ['Cipocok Jaya', 'Curug', 'Kasemen', 'Serang', 'Taktakan'],
                    'Cilegon': ['Cibeber', 'Cilegon', 'Citangkil', 'Ciwandan', 'Gerogol'],
                    'Tangerang Selatan': ['Ciputat', 'Ciputat Timur', 'Pamulang', 'Pondok Aren', 'Serpong']
                }
            };

            const provinceSelect = document.getElementById('province-select');
            const citySelect = document.getElementById('city-select');
            const districtSelect = document.getElementById('district-select');

            // Populate Provinces
            Object.keys(locations).forEach(prov => {
                const option = document.createElement('option');
                option.value = prov;
                option.textContent = prov;
                provinceSelect.appendChild(option);
            });

            // Handle Province Change
            provinceSelect.addEventListener('change', function() {
                const prov = this.value;
                citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                districtSelect.disabled = true;

                if (prov && locations[prov]) {
                    Object.keys(locations[prov]).forEach(city => {
                        const option = document.createElement('option');
                        option.value = city;
                        option.textContent = city;
                        citySelect.appendChild(option);
                    });
                    citySelect.disabled = false;
                } else {
                    citySelect.disabled = true;
                }
            });

            // Handle City Change
            citySelect.addEventListener('change', function() {
                const prov = provinceSelect.value;
                const city = this.value;
                districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';

                if (prov && city && locations[prov][city]) {
                    locations[prov][city].forEach(dist => {
                        const option = document.createElement('option');
                        option.value = dist;
                        option.textContent = dist;
                        districtSelect.appendChild(option);
                    });
                    districtSelect.disabled = false;
                } else {
                    districtSelect.disabled = true;
                }
            });

            // Pre-fill if old values exist (optional, basic implementation)
            const oldProvince = "{{ old('pic_province') }}";
            const oldCity = "{{ old('pic_city') }}";
            const oldDistrict = "{{ old('pic_district') }}";

            if (oldProvince && locations[oldProvince]) {
                provinceSelect.value = oldProvince;
                provinceSelect.dispatchEvent(new Event('change'));
                
                if (oldCity && locations[oldProvince][oldCity]) {
                    citySelect.value = oldCity;
                    citySelect.dispatchEvent(new Event('change'));
                    
                    if (oldDistrict) {
                        districtSelect.value = oldDistrict;
                    }
                }
            }
        });
    </script>
</x-guest-layout>

