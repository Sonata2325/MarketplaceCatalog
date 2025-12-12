@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Detail Validasi Seller</h2>
        <a href="{{ route('admin.sellers.index') }}" class="text-gray-600 dark:text-gray-400 hover:underline">Kembali ke Daftar</a>
    </div>

    @if(session('status'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-soft overflow-hidden mb-6">
        <!-- Header Section -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 flex justify-between items-start">
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $seller->store_name }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Terdaftar pada: {{ $seller->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold shadow-sm 
                    {{ $seller->status === 'ACTIVE' ? 'bg-green-600 text-white' : 
                       ($seller->status === 'REJECTED' ? 'bg-red-600 text-white' : 'bg-yellow-500 text-white') }}">
                    {{ $seller->status }}
                </span>
                @if($seller->is_active)
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">Aktif</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-800 border border-gray-200">Non-Aktif</span>
                @endif
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8 bg-white dark:bg-gray-800">
            <!-- Informasi Akun User -->
            <div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-gray-200 dark:border-gray-600 pb-2">Informasi Akun User</h4>
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nama Akun</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->user?->name ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Email Akun</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->user?->email ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Status Email</dt>
                        <dd class="font-bold {{ $seller->user?->hasVerifiedEmail() ? 'text-green-600 dark:text-green-400' : 'text-yellow-600 dark:text-yellow-400' }} text-right">
                            {{ $seller->user?->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum Verifikasi' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Informasi Toko -->
            <div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-gray-200 dark:border-gray-600 pb-2">Informasi Toko</h4>
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nama Toko</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->store_name }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Slug</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->slug }}</dd>
                    </div>
                    <div class="flex flex-col mt-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-2">Deskripsi Toko</dt>
                        <dd class="text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 p-3 rounded text-sm">{{ $seller->store_description ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Informasi Kontak & PIC -->
            <div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-gray-200 dark:border-gray-600 pb-2">Informasi Kontak & PIC</h4>
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nama PIC</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->pic_name ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nomor Telepon PIC</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->pic_phone ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Email PIC</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->pic_email ?? '-' }}</dd>
                    </div>
                    
                    <div class="mt-4">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-2">Foto PIC</dt>
                        <dd>
                            @if($seller->pic_photo_path)
                                <a href="{{ asset('storage/'.$seller->pic_photo_path) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$seller->pic_photo_path) }}" class="h-48 w-auto rounded object-cover border-2 border-gray-300 dark:border-gray-600 hover:opacity-90 transition-opacity" alt="Foto PIC">
                                    <span class="text-xs text-blue-600 dark:text-blue-400 mt-1 block font-medium">Klik untuk memperbesar</span>
                                </a>
                            @else
                                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 border border-gray-200 dark:border-gray-700 rounded text-center">
                                    <p class="text-gray-500 dark:text-gray-400 italic">Tidak ada foto profil yang diunggah</p>
                                </div>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Alamat Lengkap -->
            <div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-gray-200 dark:border-gray-600 pb-2">Alamat Lengkap</h4>
                <dl class="space-y-4 text-sm">
                    <div class="border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">Alamat Jalan</dt>
                        <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->pic_street ?? '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4 border-b border-gray-100 dark:border-gray-700 pb-2">
                        <div>
                            <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">RT / RW</dt>
                            <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->pic_rt ?? '-' }} / {{ $seller->pic_rw ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">Kode Pos</dt>
                            <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->postal_code ?? '-' }}</dd>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 border-b border-gray-100 dark:border-gray-700 pb-2">
                        <div>
                            <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">Kelurahan/Desa</dt>
                            <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->pic_village ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">Kecamatan</dt>
                            <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->pic_district ?? '-' }}</dd>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 border-b border-gray-100 dark:border-gray-700 pb-2">
                        <div>
                            <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">Kota/Kabupaten</dt>
                            <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->pic_city ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-1">Provinsi</dt>
                            <dd class="font-bold text-gray-900 dark:text-white">{{ $seller->pic_province ?? '-' }}</dd>
                        </div>
                    </div>
                </dl>
            </div>

            <!-- Legalitas & Identitas -->
            <div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-gray-200 dark:border-gray-600 pb-2">Identitas & Legalitas</h4>
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nomor KTP (NIK)</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->pic_ktp_number ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nomor NPWP</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->npwp_number ?? '-' }}</dd>
                    </div>
                    
                    <div class="mt-4">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold mb-2">File KTP</dt>
                        <dd>
                            @if($seller->pic_ktp_file_path)
                                @if(Str::endsWith(strtolower($seller->pic_ktp_file_path), '.pdf'))
                                    <a href="{{ asset('storage/'.$seller->pic_ktp_file_path) }}" target="_blank" class="flex items-center gap-2 text-blue-600 dark:text-blue-400 hover:text-blue-700 font-bold bg-blue-50 dark:bg-blue-900/30 p-3 rounded border border-blue-200 dark:border-blue-800">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        Lihat Dokumen PDF
                                    </a>
                                @else
                                    <a href="{{ asset('storage/'.$seller->pic_ktp_file_path) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$seller->pic_ktp_file_path) }}" class="w-full max-w-md rounded object-cover border-2 border-gray-300 dark:border-gray-600 hover:opacity-90 transition-opacity" alt="Scan KTP">
                                        <span class="text-xs text-blue-600 dark:text-blue-400 mt-1 block font-medium">Klik untuk memperbesar</span>
                                    </a>
                                @endif
                            @else
                                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 border border-gray-200 dark:border-gray-700 rounded text-center">
                                    <p class="text-gray-500 dark:text-gray-400 italic">Tidak ada file KTP yang diunggah</p>
                                </div>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Informasi Bank -->
            <div>
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b-2 border-gray-200 dark:border-gray-600 pb-2">Informasi Bank</h4>
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nama Bank</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->bank_name ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                        <dt class="text-gray-600 dark:text-gray-400 font-semibold">Nomor Rekening</dt>
                        <dd class="font-bold text-gray-900 dark:text-white text-right">{{ $seller->bank_account_number ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        @if($seller->rejection_reason)
        <div class="p-6 bg-red-50 dark:bg-red-900/20 border-t border-red-100 dark:border-red-900/50">
            <h4 class="text-md font-semibold text-red-800 dark:text-red-300 mb-2">Riwayat Penolakan Terakhir</h4>
            <p class="text-sm text-red-700 dark:text-red-400">{{ $seller->rejection_reason }}</p>
        </div>
        @endif
    </div>

    <!-- Action Buttons -->
    @if($seller->status !== 'ACTIVE')
    <div class="flex flex-col md:flex-row gap-4 justify-end items-start md:items-center bg-white dark:bg-gray-800 p-6 rounded-lg shadow-soft">
        <form method="POST" action="{{ route('admin.sellers.approve', $seller) }}" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui seller ini?');">
            @csrf
            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg shadow-sm font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Setujui Seller
            </button>
        </form>

        <div class="border-l border-gray-200 dark:border-gray-700 h-8 hidden md:block"></div>

        <form method="POST" action="{{ route('admin.sellers.reject', $seller) }}" class="flex-1 w-full md:w-auto flex flex-col md:flex-row gap-2">
            @csrf
            <input type="text" name="reason" class="flex-1 border rounded-lg p-2.5 border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-red-500 outline-none w-full md:w-80" placeholder="Masukkan alasan penolakan..." required>
            <button class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg shadow-sm font-medium transition-colors flex items-center gap-2 justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                Tolak
            </button>
        </form>
    </div>
    @endif
</div>
@endsection