<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            {{-- Tombol Kembali dihapus dari sini --}}
            <h2 class="font-semibold text-xl text-jm-blue dark:text-gray-200 leading-tight">
                Detail Laporan Survey
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                        {{-- Kolom Kiri untuk Foto Lampiran --}}
                        <div class="md:col-span-1">
                            @if($survey->attachment_path)
                                <a href="{{ asset('storage/' . $survey->attachment_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $survey->attachment_path) }}" alt="Lampiran" class="w-full h-auto rounded-lg object-cover shadow-md hover:opacity-90 transition-opacity">
                                </a>
                                <p class="text-sm text-gray-500 mt-2 text-center">Klik gambar untuk memperbesar</p>
                            @else
                                <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center border">
                                    <span class="text-gray-500">Tidak Ada Lampiran</span>
                                </div>
                            @endif
                        </div>

                        {{-- Kolom Kanan untuk Data Detail --}}
                        <div class="md:col-span-2">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                                <x-detail-item label="Barang yang Dilaporkan" :value="$survey->inventory->item_name . ' (' . $survey->inventory->inventory_code . ')'" />
                                <x-detail-item label="Pelapor" :value="$survey->reporter->name" />
                                <x-detail-item label="Tipe Laporan" :value="$survey->report_type" />
                                <x-detail-item label="Prioritas" :value="$survey->priority" />
                                <x-detail-item label="Status Laporan" :value="$survey->status" />
                                <x-detail-item label="Tanggal Laporan" :value="\Carbon\Carbon::parse($survey->report_date)->isoFormat('DD MMMM YYYY')" />
                                
                                <div class="sm:col-span-2">
                                     <x-detail-item label="Deskripsi Masalah" :value="$survey->description ?? '-' " />
                                </div>
                                 <div class="sm:col-span-2">
                                     <x-detail-item label="Catatan Tindakan (oleh Admin)" :value="$survey->action_notes ?? 'Belum ada tindakan.'" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL KEMBALI DIPINDAHKAN DAN DIUBAH WARNANYA DI SINI --}}
            <div class="mt-6">
                <a href="{{ route('surveys.list') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors">
                    &larr; Kembali
                </a>
            </div>

        </div>
    </div>
</div>