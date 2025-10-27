<div class="relative">
    
    {{-- Input Pencarian dengan Ikon --}}
    <div class="relative">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
        </span>
        <input 
            type="text"
            class="block w-full py-2 pl-10 pr-3 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-jm-blue focus:border-jm-blue sm:text-sm"
            placeholder="Cari di seluruh modul..."
            wire:model.live.debounce.300ms="query"
        >
    </div>

    {{-- Daftar Hasil Pencarian (Logika Disederhanakan) --}}
    @if (strlen($query) > 2)
        <div class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg max-h-96 overflow-auto">
            
            @if (collect($results)->flatMap->isNotEmpty())
                <ul>
                    @foreach ($results as $group => $items)
                        @if ($items->isNotEmpty())
                            <li class="px-4 py-2 text-xs font-bold text-gray-500 uppercase border-b">{{ $group }}</li>
                            
                            @foreach ($items as $item)
                                @php
                                    $url = '#';
                                    $title = '';
                                    $subtitle = '';

                                    if ($group === 'Inventaris') {
                                        $url = route('inventories.detail', $item);
                                        $title = $item->item_name;
                                        $subtitle = $item->inventory_code;
                                    } elseif ($group === 'Survey') {
                                        $url = route('surveys.detail', $item);
                                        $title = \Illuminate\Support\Str::limit($item->description, 40);
                                        $subtitle = 'Laporan oleh: ' . ($item->reporter->name ?? 'N/A');
                                    } elseif ($group === 'Jadwal Pemeliharaan') {
                                        // Mengarah ke halaman daftar dengan parameter pencarian
                                        $url = route('schedules.list', ['search' => $item->activity_name]); 
                                        $title = $item->activity_name;
                                        $subtitle = 'PJ: ' . ($item->personInCharge->name ?? 'N/A');
                                    }elseif ($group === 'Pengguna') {
                                        $url = route('users.detail', $item);
                                        $title = $item->name;
                                        $subtitle = $item->email;
                                    }
                                @endphp

                                <li wire:key="{{ $group }}-{{ $item->id }}">
                                    <a href="{{ $url }}" class="block px-4 py-3 hover:bg-gray-100">
                                        <p class="text-sm font-medium text-gray-900">{{ $title }}</p>
                                        <p class="text-xs text-gray-500">{{ $subtitle }}</p>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    @endforeach
                </ul>
            @else
                <div class="px-4 py-3 text-sm text-gray-500">Tidak ada hasil ditemukan untuk "{{ $query }}"</div>
            @endif
        </div>
    @endif
</div>