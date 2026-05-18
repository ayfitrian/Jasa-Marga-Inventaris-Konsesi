<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-gray-200 leading-tight">
                Jadwal Monitoring & Pemeliharaan
            </h2>
            
            @can('admin')
            <a href="{{ route('schedules.create') }}" class="inline-flex items-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Jadwal Pemeliharaan
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                 @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                @endif

                {{-- ====================================================== --}}
                {{--         BAGIAN BARU: AREA FILTER & TOMBOL              --}}
                {{-- ====================================================== --}}
                <div class="mb-4 grid grid-cols-1 md:grid-cols-5 gap-4">
                    @if(auth()->user()->role === 'admin')
                        {{-- TAMPILAN FILTER UNTUK ADMIN --}}
                        <div class="md:col-span-3">
                            <input wire:model.defer="filterPj" type="text" placeholder="Cari nama penanggung jawab..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-jm-blue focus:ring-jm-blue">
                        </div>
                        <div>
                            <select wire:model.defer="filterStatus" class="w-full rounded-md border-gray-300 shadow-sm focus:border-jm-blue focus:ring-jm-blue">
                                <option value="">Semua Status</option>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <div>
                            <button wire:click="$refresh" class="w-full inline-flex items-center justify-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors h-full">
                                Filter
                            </button>
                        </div>
                    @else
                        {{-- TAMPILAN FILTER UNTUK STAF --}}
                        <div class="md:col-span-3">
                            <input wire:model.defer="searchActivity" type="text" placeholder="Cari nama aktivitas..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-jm-blue focus:ring-jm-blue">
                        </div>
                        <div>
                            <select wire:model.defer="filterStatus" class="w-full rounded-md border-gray-300 shadow-sm focus:border-jm-blue focus:ring-jm-blue">
                                <option value="">Semua Status</option>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <div>
                            <button wire:click="$refresh" class="w-full inline-flex items-center justify-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors h-full">
                                Filter
                            </button>
                        </div>
                    @endif
                </div> 

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aktivitas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Dijadwalkan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang Terkait</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Frekuensi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penanggung Jawab</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                @can('admin')
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200">
                            @forelse($schedules as $schedule)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $schedule->activity_name }}</td>
                                {{-- PERBAIKAN LOGIKA: Gunakan start_date sebagai tanggal dijadwalkan --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($schedule->start_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $schedule->inventory->item_name ?? 'Umum' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $schedule->frequency }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $schedule->personInCharge->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span @class(['px-2 inline-flex text-xs leading-5 font-semibold rounded-full', 'bg-green-100 text-green-800' => $schedule->is_active, 'bg-gray-100 text-gray-800' => !$schedule->is_active])>
                                        {{ $schedule->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                @can('admin')
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center justify-center space-x-4">
                                        <a href="{{ route('schedules.edit', $schedule) }}" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-jm-blue hover:text-jm-blue/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.536L16.732 3.732z" /></svg>
                                        </a>
                                        
                                        {{-- DIUBAH: Tombol hapus sekarang memanggil modal --}}
                                        <button wire:click="confirmDelete({{ $schedule->id }})" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600 hover:text-red-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </td>
                                @endcan
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center p-4 text-gray-500">Belum ada jadwal yang dibuat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($schedules->hasPages())
                <div class="mt-4">
                    {{ $schedules->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{--                BAGIAN BARU: MODAL KONFIRMASI HAPUS      --}}
    {{-- ====================================================== --}}
    @if ($confirmingDeletion)
        <div 
            class="fixed inset-0 bg-black bg-opacity-60 z-50 flex justify-center items-center p-4"
            x-data="{ show: @entangle('confirmingDeletion') }"
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div 
                class="bg-white p-6 rounded-2xl shadow-xl text-center max-w-sm mx-auto"
                @click.away="$wire.cancelDelete()"
                x-show="show"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
            >
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                    <svg class="h-6 w-6 text-jm-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-4">Konfirmasi Hapus</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Apakah Anda yakin ingin menghapus jadwal ini?
                </p>
                <div class="mt-5 flex justify-center space-x-4">
                    <button 
                        wire:click="cancelDelete()"
                        class="px-6 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
                    >
                        Tidak
                    </button>
                    <button 
                        wire:click="deleteItem()"
                        wire:loading.attr="disabled"
                        class="px-6 py-2 text-sm font-medium text-jm-blue bg-jm-yellow rounded-lg hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 disabled:bg-yellow-300"
                    >
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
