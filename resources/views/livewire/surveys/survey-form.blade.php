<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-blue-300 leading-tight">
                {{ $surveyId ? 'Detail & Tindak Lanjut Laporan' : 'Buat Laporan Survey Baru' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form wire:submit="save">
                    <div class="space-y-6">
                        <fieldset @if(auth()->user()->role === 'admin' && $surveyId) disabled @endif>
                            {{-- GANTI BAGIAN DROPDOWN 'maintenanceScheduleId' DENGAN INI --}}
                        <div class="mb-6 bg-blue-50 p-4 rounded-lg border border-blue-100">
                            <x-input-label for="maintenanceScheduleId" value="Dasar Laporan (Sumber)" />
                            <select wire:model.defer="maintenanceScheduleId" id="maintenanceScheduleId" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-jm-blue font-medium focus:ring-jm-blue focus:border-jm-blue">
                                <option value="">-- Laporan Umum / Insidental --</option>
                                @if(count($assignedSchedules) > 0)
                                    <optgroup label="Jadwal Saya (Perintah Kerja)">
                                        @foreach($assignedSchedules as $schedule)
                                            {{-- FORMAT TAMPILAN: 📅 29/11 - Nama Aktivitas --}}
                                            <option value="{{ $schedule->id }}">
                                                📅 {{ \Carbon\Carbon::parse($schedule->start_date)->format('d/m') }} - {{ $schedule->activity_name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Pilih Jadwal jika ini adalah tindak lanjut perintah kerja, atau "Laporan Umum" untuk temuan sendiri.</p>
                        </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="inventoryId" value="Barang Inventaris" />
                                    {{-- DIUBAH: wire:model menjadi "inventoryId" dan ditambahkan .defer --}}
                                    <select wire:model.defer="inventoryId" id="inventoryId" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm disabled:bg-gray-200">
                                        <option value="">Pilih Barang...</option>
                                        @foreach($inventories as $inventory)
                                        <option value="{{ $inventory->id }}">{{ $inventory->item_name }} ({{$inventory->inventory_code}})</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('inventoryId')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="newCondition" value="Kondisi Barang Saat Ini" />
                                    <select wire:model.defer="newCondition" id="newCondition" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm disabled:bg-gray-200">
                                        <option value="">-- Jangan ubah kondisi --</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Cukup Baik">Cukup Baik</option>
                                        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                                        <option value="Rusak">Rusak</option>
                                        <option value="Tidak Layak Pakai">Tidak Layak Pakai</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('newCondition')" class="mt-2" />
                                    <p class="mt-1 text-xs text-gray-500">Pilih kondisi baru jika ada perubahan.</p>
                                </div>
                                
                                <div>
                                    <x-input-label for="reportType" value="Tipe Laporan" />
                                    {{-- DIUBAH: wire:model menjadi "reportType" dan ditambahkan .defer --}}
                                    <select wire:model.defer="reportType" id="reportType" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm disabled:bg-gray-200">
                                        <option value="Perbaikan">Perbaikan</option>
                                        <option value="Penggantian">Penggantian</option>
                                        <option value="Perlu Cek">Perlu Cek</option>
                                        <option value="Saran">Saran</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('reportType')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="priority" value="Tingkat Prioritas" />
                                    {{-- DIUBAH: wire:model menjadi "priority" dan ditambahkan .defer --}}
                                    <select wire:model.defer="priority" id="priority" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm disabled:bg-gray-200">
                                        <option value="Rendah">Rendah</option>
                                        <option value="Sedang">Sedang</option>
                                        <option value="Mendesak">Mendesak</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="attachment" value="Unggah Foto/Lampiran" />
                                    {{-- DIUBAH: wire:model menjadi "attachment" dan ditambahkan .defer --}}
                                    <input wire:model.defer="attachment" type="file" id="attachment" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-jm-blue hover:file:bg-blue-100 disabled:opacity-50">
                                    <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <x-input-label for="description" value="Deskripsi Kondisi/Masalah" />
                                    {{-- DIUBAH: wire:model menjadi "description" dan ditambahkan .defer --}}
                                    <textarea wire:model.defer="description" id="description" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm disabled:bg-gray-200"></textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>
                            </div>
                        </fieldset>
                        
                        {{-- Bagian Tindak Lanjut (Admin Only) --}}
                        @if(auth()->user()->role === 'admin' && $surveyId)
                        <div class="border-t pt-6 mt-6">
                             <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tindak Lanjut Laporan</h3>
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                                <div>
                                    <x-input-label for="status" value="Ubah Status Laporan" />
                                    {{-- DIUBAH: wire:model menjadi "status" dan ditambahkan .defer --}}
                                    <select wire:model.defer="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                        <option value="Baru">Baru</option>
                                        <option value="Diterima">Diterima</option>
                                        <option value="Dalam Proses">Dalam Proses</option>
                                        <option value="Ditangguhkan">Ditangguhkan</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <x-input-label for="actionNotes" value="Catatan Tindakan" />
                                    {{-- DIUBAH: wire:model menjadi "actionNotes" dan ditambahkan .defer --}}
                                    <textarea wire:model.defer="actionNotes" id="actionNotes" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                                     <x-input-error :messages="$errors->get('actionNotes')" class="mt-2" />
                                </div>
                             </div>
                        </div>
                        @endif
                    </div>
                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('surveys.list') }}" wire:navigate class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button type="submit">
                            {{ __('Simpan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>