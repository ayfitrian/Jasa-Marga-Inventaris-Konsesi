<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-gray-200 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <div class="w-full max-w-xs">
                @livewire('global-search')
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-jm-blue/80 from-jm-blue to-blue-600 text-white p-8 rounded-xl shadow-lg mb-8 flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold">
                        Hallo, {{ auth()->user()->name }}!
                    </h2>
                    <p class="mt-2 text-blue-200">
                        Selamat datang kembali di Sistem Inventaris Konsesi JTT
                        Website ini dirancang untuk memudahkan pengelolaan data inventaris dan pemeliharaan barang pada wilayah Konsesi Jalan Tol Palimanan–Kanci milik PT Jasa Marga Transjawa Tol.
                        Pantau kondisi aset, lakukan survey inventaris, dan jadwalkan pemeliharaan dengan lebih efisien dan terintegrasi.
                    </p>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-blue-300 opacity-50 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>

            {{-- ====================================================== --}}
            {{--           BAGIAN 1: KARTU STATISTIK (ATAS)            --}}
            {{-- ====================================================== --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <a href="{{ route('inventories.list') }}" wire:navigate class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500 hover:bg-gray-50 transition-colors">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold text-gray-500">Barang Rusak dan Perlu Perbaikan</h3>
                        <p class="text-4xl font-bold mt-2">{{ $damagedInventories }}</p>
                    </div>
                </a>
                <a href="{{ route('surveys.list', ['filterStatus' => 'Baru']) }}" wire:navigate class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-jm-yellow hover:bg-gray-50 transition-colors">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold text-gray-500">Laporan Survey Baru</h3>
                        <p class="text-4xl font-bold mt-2">{{ $newSurveys }}</p>
                    </div>
                </a>
                <a href="{{ route('schedules.list') }}" wire:navigate class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500 hover:bg-gray-50 transition-colors">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold text-gray-500">Jadwal Monitoring (Bulan Ini)</h3>
                        <p class="text-4xl font-bold mt-2">{{ $upcomingSchedules }}</p>
                    </div>
                </a>
            </div>

            {{-- ====================================================== --}}
            {{--             BAGIAN 2: GRAFIK VISUAL (BAWAH)             --}}
            {{-- ====================================================== --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-500 mb-4">Kondisi Barang Inventaris</h3>
                    <div class="w-full h-80">
                        <canvas id="conditionChart"></canvas>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-500 mb-4">Jumlah Inventaris per Kategori</h3>
                    <div class="w-full h-80">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- SCRIPT GRAFIK LINGKARAN --}}
    @script
    <script>
        const ctx = document.getElementById('conditionChart');
        const chartLabels = @json($chartLabels);
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'doughnut', // Tipe grafik: doughnut, pie, bar, line
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Barang',
                    data: chartData,
                    backgroundColor: [ 
                        '#005EA2', // Biru Jasa Marga : Baik 
                        '#FFC72C', // Kuning Jasa Marga : Cukup Baik
                        '#DC2626', // Merah : Perlu Perbaikan
                        '#16A34A', // Hijau : Rusak
                        '#6B7280', // Abu-abu : Tidak Layak Pakai
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
            }
        });

        // SCRIPT BARU UNTUK GRAFIK BATANG (KATEGORI)
        const categoryCtx = document.getElementById('categoryChart');
        if (categoryCtx) {
            let categoryChartInstance = Chart.getChart(categoryCtx);
            if (categoryChartInstance) {
                categoryChartInstance.destroy();
            }
            new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: @json($categoryChartLabels),
                    datasets: [{
                        label: 'Jumlah Barang',
                        data: @json($categoryChartData),
                        backgroundColor: [
                            'rgba(0, 94, 162, 0.7)',   // Biru Jasa Marga
                            'rgba(255, 199, 44, 0.7)', // Kuning Jasa Marga
                            'rgba(22, 163, 74, 0.7)',  // Hijau
                            'rgba(220, 38, 38, 0.7)',  // Merah
                            'rgba(107, 114, 128, 0.7)' // Abu-abu
                        ],
                        borderColor: [
                            '#005EA2',
                            '#FFC72C',
                            '#16A34A',
                            '#DC2626',
                            '#6B7280'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    </script>
    @endscript

</div>