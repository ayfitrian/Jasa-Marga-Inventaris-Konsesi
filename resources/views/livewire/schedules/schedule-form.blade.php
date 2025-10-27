<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-blue-300 leading-tight">
                {{ $scheduleId ? 'Edit Jadwal Pemeliharaan' : 'Buat Jadwal Baru' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form wire:submit="save" class="space-y-6">
                    <div>
                        <x-input-label for="activityName" value="Nama Aktivitas" />
                        {{-- DIUBAH: wire:model menjadi "activityName" dan ditambahkan .defer --}}
                        <x-text-input wire:model.defer="activityName" id="activityName" class="block mt-1 w-full" type="text" required />
                        <x-input-error :messages="$errors->get('activityName')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="inventoryId" value="Barang Terkait (Opsional)" />
                        {{-- DIUBAH: wire:model menjadi "inventoryId" dan ditambahkan .defer --}}
                        <select wire:model.defer="inventoryId" id="inventoryId" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Umum / Tidak spesifik</option>
                            @foreach($inventories as $inventory)
                            <option value="{{ $inventory->id }}">{{ $inventory->item_name }}</option>
                            @endforeach
                        </select>
                         <x-input-error :messages="$errors->get('inventoryId')" class="mt-2" />
                    </div>
                     <div>
                        <x-input-label for="frequency" value="Frekuensi" />
                        {{-- DIUBAH: wire:model menjadi "frequency" dan ditambahkan .defer --}}
                        <select wire:model.defer="frequency" id="frequency" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Triwulanan">Triwulanan</option>
                            <option value="Tahunan">Tahunan</option>
                        </select>
                         <x-input-error :messages="$errors->get('frequency')" class="mt-2" />
                    </div>
                     <div>
                        <x-input-label for="startDate" value="Tanggal Mulai Berlaku" />
                        {{-- DIUBAH: wire:model menjadi "startDate" dan ditambahkan .defer --}}
                        <x-text-input wire:model.defer="startDate" id="startDate" class="block mt-1 w-full" type="date" required />
                         <x-input-error :messages="$errors->get('startDate')" class="mt-2" />
                    </div>
                     <div>
                        <x-input-label for="personInChargeId" value="Penanggung Jawab" />
                        {{-- DIUBAH: wire:model menjadi "personInChargeId" dan ditambahkan .defer --}}
                        <select wire:model.defer="personInChargeId" id="personInChargeId" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Penanggung Jawab</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                         <x-input-error :messages="$errors->get('personInChargeId')" class="mt-2" />
                    </div>
                     <div>
                        <x-input-label for="isActive" value="Status" />
                         <div class="flex items-center space-x-4 mt-1">
                            <label class="flex items-center">
                                {{-- DIUBAH: wire:model menjadi "isActive" dan ditambahkan .defer --}}
                                <input type="radio" name="isActive" wire:model="isActive" value="1" class="text-jm-blue">
                                <span class="ml-2">Aktif</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="isActive" wire:model="isActive" value="0" class="text-jm-blue">
                                <span class="ml-2">Nonaktif</span>
                            </label>
                        </div>
                         <x-input-error :messages="$errors->get('isActive')" class="mt-2" />
                    </div>
                    <div class="flex items-center justify-end">
                        <a href="{{ route('schedules.list') }}" wire:navigate class="mr-4 text-sm">Batal</a>
                        <x-primary-button type="submit">
                            {{ __('Simpan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>