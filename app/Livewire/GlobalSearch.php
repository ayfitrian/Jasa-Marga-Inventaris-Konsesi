<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Inventory;
use App\Models\Survey;
use App\Models\User;
use App\Models\MaintenanceSchedule;

class GlobalSearch extends Component
{
    public string $query = '';
    public array $results = [];

    public function updatedQuery()
    {
        if (strlen($this->query) > 2) {
            // Cari Inventaris
            $inventoryResults = Inventory::where('item_name', 'like', '%' . $this->query . '%')
                ->orWhere('inventory_code', 'like', '%' . $this->query . '%')
                ->limit(5)
                ->get();

            // =======================================================
            //       PERBAIKAN 1: LOGIKA PENCARIAN SURVEY
            // =======================================================
            // Cari Survey berdasarkan deskripsi ATAU nama barang terkait
            $surveyResults = Survey::with(['reporter', 'inventory']) // Optimasi
                ->where(function ($q) {
                    $q->where('description', 'like', '%' . $this->query . '%')
                      ->orWhereHas('inventory', function ($subQ) {
                          $subQ->where('item_name', 'like', '%' . $this->query . '%');
                      });
                })
                ->limit(5)
                ->get();

            // =======================================================
            //       PERBAIKAN 2: LOGIKA HAK AKSES JADWAL
            // =======================================================
            $scheduleResults = MaintenanceSchedule::with('personInCharge')
                ->where('activity_name', 'like', '%' . $this->query . '%')
                ->limit(5)
                ->get();

            // Cari Pengguna
            $userResults = User::where('name', 'like', '%' . $this->query . '%')
                ->limit(5)
                ->get();
            
            // Gabungkan semua hasil
            $this->results = [
                'Inventaris'          => $inventoryResults,
                'Survey'              => $surveyResults,
                'Jadwal Pemeliharaan' => $scheduleResults,
                'Pengguna'            => $userResults,
            ];

        } else {
            $this->results = [];
        }
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}