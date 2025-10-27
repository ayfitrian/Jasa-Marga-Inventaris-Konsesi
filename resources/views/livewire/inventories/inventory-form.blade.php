<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-blue-300 leading-tight">
                {{ $inventoryId ? 'Edit Barang Inventaris' : 'Tambah Barang Inventaris Baru' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form wire:submit.prevent="save" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <x-input-label for="item_name" :value="__('Nama Barang')" />
                            {{-- DIUBAH: wire:model menjadi "itemName" --}}
                            <x-text-input wire:model.defer="itemName" id="item_name" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('itemName')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="inventory_code" :value="__('Kode Inventaris')" />
                             {{-- DIUBAH: wire:model menjadi "inventoryCode" --}}
                            <x-text-input wire:model.defer="inventoryCode" id="inventory_code" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('inventoryCode')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="category_id" :value="__('Kategori Barang')" />
                             {{-- DIUBAH: wire:model menjadi "categoryId" --}}
                            <select wire:model.defer="categoryId" id="category_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('categoryId')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="specific_location" :value="__('Lokasi Spesifik')" />
                             {{-- DIUBAH: wire:model menjadi "specificLocation" --}}
                            <x-text-input wire:model.defer="specificLocation" id="specific_location" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('specificLocation')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="purchase_date" :value="__('Tanggal Perolehan/Instalasi')" />
                             {{-- DIUBAH: wire:model menjadi "purchaseDate" --}}
                            <x-text-input wire:model.defer="purchaseDate" id="purchase_date" class="block mt-1 w-full" type="date" required />
                            <x-input-error :messages="$errors->get('purchaseDate')" class="mt-2" />
                        </div>
                        
                        <div>
                            <x-input-label for="condition" :value="__('Kondisi Saat Ini')" />
                             {{-- DIUBAH: wire:model menjadi "condition" --}}
                            <select wire:model.defer="condition" id="condition" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Baik">Baik</option>
                                <option value="Cukup Baik">Cukup Baik</option>
                                <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Tidak Layak Pakai">Tidak Layak Pakai</option>
                            </select>
                             <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="quantity" :value="__('Jumlah')" />
                            <x-text-input wire:model.defer="quantity" id="quantity" class="block mt-1 w-full" type="number" required />
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="unit" :value="__('Satuan (contoh: unit, buah, set)')" />
                            <x-text-input wire:model.defer="unit" id="unit" class="block mt-1 w-full" type="text" required />
                            <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="description" :value="__('Deskripsi Tambahan')" />
                             {{-- DIUBAH: wire:model menjadi "description" --}}
                            <textarea wire:model.defer="description" id="description" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm"></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="photo" :value="__('Unggah Foto')" />
                            <input wire:model="photo" type="file" id="photo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-jm-blue hover:file:bg-blue-100">
                            <div wire:loading wire:target="photo" class="mt-2 text-sm text-gray-500">Uploading...</div>
                            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                            
                            @if ($photo)
                                <div class="mt-4">
                                    <p>Pratinjau Foto Baru:</p>
                                    <img src="{{ $photo->temporaryUrl() }}" class="w-48 h-48 object-cover rounded-md mt-2">
                                </div>
                            @elseif ($existingPhotoPath)
                                <div class="mt-4">
                                    <p>Foto Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $existingPhotoPath) }}" class="w-48 h-48 object-cover rounded-md mt-2">
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('inventories.list') }}" wire:navigate class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                            Batal
                        </a>

                        <x-primary-button type="submit">
                            {{ __('Simpan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>