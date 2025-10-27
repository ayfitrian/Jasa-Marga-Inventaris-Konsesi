<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-jm-blue dark:text-gray-200 leading-tight flex justify-between items-center min-h-12">
            Log Aktivitas Pengguna
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- SATU KARTU PEMBUNGKUS UTAMA --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="sm:col-span-2 lg:col-span-3">
                        <input wire:model.defer="search" type="text" placeholder="Cari deskripsi aksi..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-jm-blue focus:ring-jm-blue">
                    </div>
                    <div>
                        <select wire:model.defer="filterUser" class="w-full rounded-md border-gray-300 shadow-sm focus:border-jm-blue focus:ring-jm-blue">
                            <option value="">Semua Pengguna</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button wire:click="$refresh" class="w-full h-full inline-flex items-center justify-center px-4 py-2 bg-jm-blue text-white rounded-md text-sm font-semibold hover:bg-jm-blue/90 transition-colors">
                            Filter
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengguna</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Detail Perubahan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200">
                            @forelse($logs as $log)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $log->causer->name ?? 'Sistem' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $log->description }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if($log->event === 'updated' && $log->properties->has('old'))
                                            <ul class="list-disc list-inside text-xs">
                                                @foreach($log->properties['attributes'] as $key => $value)
                                                    @if(isset($log->properties['old'][$key]) && $log->properties['old'][$key] != $value)
                                                        <li>
                                                            <strong>{{ $key }}:</strong>
                                                            <span class="text-red-600">{{ Str::limit($log->properties['old'][$key], 20) }}</span> &rarr; <span class="text-green-600">{{ Str::limit($value, 20) }}</span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @elseif($log->event === 'created')
                                            <span class="text-green-600">Data baru dibuat.</span>
                                        @elseif($log->event === 'deleted')
                                             <span class="text-red-600">Data dihapus.</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center p-4 text-gray-500">Tidak ada aktivitas tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                 @if($logs->hasPages())
                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>