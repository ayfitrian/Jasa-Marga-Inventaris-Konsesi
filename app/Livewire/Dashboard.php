<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Inventory;
use App\Models\Survey;
use App\Models\MaintenanceSchedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    // Hapus properti totalInventories karena akan diganti grafik
    // public $totalInventories; 
    public $damagedInventories;
    public $newSurveys;
    public $upcomingSchedules;

    // Properti baru untuk data grafik
    public $chartLabels;
    public $chartData;
    public $categoryChartLabels;
    public $categoryChartData;

    public function mount()
    {
        // Data untuk kartu statistik
        $this->damagedInventories = Inventory::whereIn('condition', ['Rusak', 'Perlu Perbaikan'])->count();
        $this->newSurveys = Survey::where('status', 'Baru')->count();
        $this->upcomingSchedules = MaintenanceSchedule::where('is_active', true)
            ->whereMonth('start_date', now()->month)
            ->whereYear('start_date', now()->year)
            ->count();
        
        // --- LOGIKA BARU UNTUK SURVEY BARU ---
        $surveyQuery = Survey::where('status', 'Baru');
        // Jika pengguna adalah staf, filter berdasarkan ID mereka
        if (Auth::user()->role === 'staf') {
            $surveyQuery->where('reporter_id', Auth::id());
        }
        $this->newSurveys = $surveyQuery->count();
        // --- AKHIR LOGIKA BARU ---

        // 3. LOGIKA JADWAL (DIPERBAIKI)
        // Hitung jadwal yang aktif dan tanggal dijadwalkannya (start_date) ada di bulan ini.
        $scheduleQuery = MaintenanceSchedule::where('is_active', true)
            ->whereMonth('start_date', now()->month)
            ->whereYear('start_date', now()->year);

        if (Auth::user()->role === 'staf') {
            // Jika staf, hanya hitung jadwal yang ditugaskan ke dia
            $scheduleQuery->where('person_in_charge_id', Auth::id());
        }
        $this->upcomingSchedules = $scheduleQuery->count();

        // Query untuk mengambil data kondisi barang
        $conditionData = Inventory::query()
            ->select('condition', DB::raw('count(*) as count'))
            ->groupBy('condition')
            ->pluck('count', 'condition');

        // Mempersiapkan data untuk dikirim ke view
        $this->chartLabels = $conditionData->keys();
        $this->chartData = $conditionData->values();

        // QUERY BARU: untuk data grafik batang (jumlah per kategori)
        $categoryData = Inventory::join('categories', 'inventories.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('count(inventories.id) as count'))
            ->groupBy('categories.name')
            ->pluck('count', 'categories.name');
        $this->categoryChartLabels = $categoryData->keys();
        $this->categoryChartData = $categoryData->values();
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('layouts.main');
    }
}