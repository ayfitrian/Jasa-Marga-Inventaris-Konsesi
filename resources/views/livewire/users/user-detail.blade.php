<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Pengguna: <span class="font-bold">{{ $user->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                        
                        {{-- Kolom Kiri untuk Foto Profil --}}
                        <div class="md:col-span-1 text-center">
                            @if($user->profile_photo_path)
                                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-48 h-48 rounded-full object-cover shadow-md mx-auto">
                            @else
                                <div class="w-48 h-48 mx-auto bg-gray-200 rounded-full flex items-center justify-center border">
                                    <span class="text-5xl font-bold text-gray-400">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <h3 class="mt-4 text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-gray-500">{{ $user->email }}</p>
                        </div>

                        {{-- Kolom Kanan untuk Data Detail --}}
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Biodata Pengguna</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                                
                                <x-detail-item label="NPP" :value="$user->npp ?? '-'" />
                                <x-detail-item label="Kantor" :value="$user->kantor ?? '-'" />
                                <x-detail-item label="Nomor Telepon" :value="$user->phone_number ?? '-'" />
                                <x-detail-item label="Jenis Kelamin" :value="$user->gender ?? '-'" />
                                <x-detail-item label="Tempat Lahir" :value="$user->birth_place ?? '-'" />
                                <x-detail-item label="Tanggal Lahir" :value="$user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->isoFormat('DD MMMM YYYY') : '-'" />
                                
                                <div class="sm:col-span-2">
                                     <x-detail-item label="Alamat" :value="$user->address ?? '-'" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('users.list') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </div>
</div>
