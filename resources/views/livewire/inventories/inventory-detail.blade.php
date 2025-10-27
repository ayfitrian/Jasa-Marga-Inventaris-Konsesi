<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-blue-300 leading-tight">
                Detail Barang: <span class="font-bold">{{ $inventory->item_name }}</span>
            </h2>
            
            {{-- <button wire:click="downloadPdf" wire:loading.attr="disabled" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md text-sm font-semibold hover:bg-red-700 transition-colors disabled:bg-red-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Download PDF
                <div wire:loading wire:target="downloadPdf" class="ml-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </button> --}}
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="py-12 px-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                        
                        {{-- Kolom Kiri untuk Foto --}}
                        <div class="md:col-span-1">
                            @if($inventory->photo_path)
                                <a href="{{ asset('storage/' . $inventory->photo_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $inventory->photo_path) }}" alt="{{ $inventory->item_name }}" class="w-full h-auto rounded-lg object-cover shadow-md hover:opacity-90 transition-opacity">
                                </a>
                            @else
                                <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center border">
                                    <span class="text-gray-500">Tidak Ada Foto</span>
                                </div>
                            @endif
                        </div>

                        {{-- Kolom Kanan untuk Data Detail --}}
                        <div class="md:col-span-2">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                                
                                <x-detail-item label="Kode Inventaris" :value="$inventory->inventory_code" />
                                <x-detail-item label="Kategori" :value="$inventory->category->name" />
                                <x-detail-item label="Jumlah" :value="$inventory->quantity" />
                                <x-detail-item label="Satuan" :value="$inventory->unit" />
                                <x-detail-item label="Kondisi" :value="$inventory->condition" />
                                <x-detail-item label="Tanggal Perolehan" :value="\Carbon\Carbon::parse($inventory->purchase_date)->isoFormat('DD MMMM YYYY')" />
                                
                                <div class="sm:col-span-2">
                                    <x-detail-item label="Lokasi Spesifik" :value="$inventory->specific_location" />
                                </div>
                                <div class="sm:col-span-2">
                                     <h3 class="text-sm font-medium text-gray-500">Deskripsi Tambahan</h3>
                                     <p class="mt-1 text-gray-800 font-semibold dark:text-gray-200 prose">{{ $inventory->description ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL KEMBALI DITAMBAHKAN DI SINI --}}
            <div class="mt-6">
                <a href="{{ route('inventories.list') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors">
                    &larr; Kembali 
                </a>
            </div>

        </div>
    </div>
</div>