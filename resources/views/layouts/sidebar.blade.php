<div class="flex flex-col h-full p-4 bg-jm-blue/80 text-white">
    <div class="shrink-0 flex items-center justify-center h-20 border-b border-white/10 px-4">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center space-y-1">
            <img src="{{ asset('images/logo-jm.png') }}" class="h-9 w-auto" alt="Logo Jasa Marga">
            <span class="text-s font-medium text-gray-200">
                Inventaris Konsesi
            </span>
        </a>
    </div>

    <nav class="flex-grow mt-6 space-y-4">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 8.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 018.25 20.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6A2.25 2.25 0 0115.75 3.75h2.25A2.25 2.25 0 0120.25 6v2.25a2.25 2.25 0 01-2.25 2.25h-2.25A2.25 2.25 0 0113.5 8.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25h-2.25a2.25 2.25 0 01-2.25-2.25v-2.25z" />
                </svg>
            </span> 
            Dashboard
        </x-sidebar-link>

        <x-sidebar-link :href="route('inventories.list')" :active="request()->routeIs('inventories.*')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                </svg>
            </span>
            Manajemen Inventaris
        </x-sidebar-link>

        <x-sidebar-link :href="route('surveys.list')" :active="request()->routeIs('surveys.*')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25A2.25 2.25 0 015.25 3h4.5M15 2.25h3.75a2.25 2.25 0 012.25 2.25v6.75a2.25 2.25 0 01-2.25 2.25h-3.75a2.25 2.25 0 01-2.25-2.25V4.5a2.25 2.25 0 012.25-2.25z" />
                </svg>
            </span>
            Laporan Survey
        </x-sidebar-link>

        <x-sidebar-link :href="route('schedules.list')" :active="request()->routeIs('schedules.*')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0h18M12.75 12.75h-1.5V12h1.5v.75zm3 0h-1.5V12h1.5v.75zm3 0h-1.5V12h1.5v.75z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12.988 16.028l-2.036-2.036a.75.75 0 10-1.06 1.06l2.555 2.554a.75.75 0 001.06 0l4.596-4.596a.75.75 0 10-1.06-1.06l-4.055 4.055z" />
                </svg>
            </span>
            Jadwal Pemeliharaan
        </x-sidebar-link>

        <x-sidebar-link :href="route('guide.show')" :active="request()->routeIs('guide.show')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                </svg>
            </span>
            Panduan Pengguna
        </x-sidebar-link>

        @can('admin')
        <x-sidebar-link :href="route('users.list')" :active="request()->routeIs('users.*')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.663M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM12 6.375a2.625 2.625 0 00-5.25 0v.003l.001.001h5.248a2.625 2.625 0 00.001-.004z" />
                </svg>
            </span>
            Manajemen Pengguna
        </x-sidebar-link>

        <x-sidebar-link :href="route('logs.activity')" :active="request()->routeIs('logs.activity')">
            <span class="mr-2 h-6 w-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                </svg>
            </span>
            Log Aktivitas
        </x-sidebar-link>
        @endcan
    </nav>

    <div class="mt-auto shrink-0 border-t border-white/10 pt-4">
        <a href="{{ route('profile.show') }}" class="flex items-center space-x-3 hover:bg-white/10 p-2 rounded-md transition-colors">
            {{-- Foto Profil atau Inisial --}}
            @if (auth()->user()->profile_photo_path)
                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="h-10 w-10 rounded-full object-cover">
            @else
                <div class="h-10 w-10 rounded-full bg-blue-700 flex items-center justify-center">
                    <span class="font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            @endif
            {{-- Nama dan Email --}}
            <div>
                <div class="font-semibold text-sm">{{ Auth::user()->name }}</div>
                <div class="text-xs text-gray-300">{{ Auth::user()->email }}</div>
            </div>
        </a>
        
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); this.closest('form').submit();"
               class="flex items-center w-full px-4 py-2 text-left text-sm rounded-md text-gray-200 hover:bg-red-500 hover:text-white">
               <span class="mr-2 h-6 w-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
               </span>
                Log Out
            </a>
        </form>
    </div>
</div>