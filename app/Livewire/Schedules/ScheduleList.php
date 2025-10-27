<?php

namespace App\Livewire\Schedules;

use Livewire\Component;
use App\Models\MaintenanceSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // <-- Pastikan ini ada
use Illuminate\Support\Facades\Gate;
use Livewire\WithPagination;

class ScheduleList extends Component
{
    use WithPagination;

    // Properti untuk filter
    public string $filterPj = '';
    public string $filterStatus = '';
    public string $searchActivity = ''; // <-- BARU: Untuk pencarian aktivitas oleh staf

    // Properti untuk modal hapus
    public bool $confirmingDeletion = false;
    public ?int $itemToDeleteId = null;

    protected $queryString = [
        'filterPj' => ['except' => ''],
        'filterStatus' => ['except' => ''],
        'searchActivity' => ['except' => ''],
    ];

    public function resetFilters()
    {
        $this->filterPj = '';
        $this->filterStatus = '';
        $this->searchActivity = '';
        $this->resetPage(); 
    }

    public function confirmDelete($id)
    {
        if (Gate::denies('admin')) {
            abort(403);
        }
        $this->itemToDeleteId = $id;
        $this->confirmingDeletion = true;
    }

    public function cancelDelete()
    {
        $this->confirmingDeletion = false;
        $this->itemToDeleteId = null;
    }

    public function deleteItem()
    {
        if (Gate::denies('admin')) {
            abort(403);
        }
        if ($this->itemToDeleteId) {
            MaintenanceSchedule::findOrFail($this->itemToDeleteId)->delete();
            
            $this->confirmingDeletion = false;
            $this->itemToDeleteId = null;
            
            session()->flash('message', 'Jadwal berhasil dihapus.');
            return redirect()->route('schedules.list');
        }
    }
    
    public function render()
    {
$query = MaintenanceSchedule::with(['inventory', 'personInCharge']);

        // =======================================================
        //          LOGIKA BARU: FILTER BERDASARKAN PERAN
        // =======================================================
        if (Auth::user()->role === 'staf') {
            // Staf hanya bisa melihat jadwal yang ditugaskan kepadanya
            $query->where('person_in_charge_id', Auth::id());
            
            // Staf mencari berdasarkan nama aktivitas
            $query->when($this->searchActivity, function ($q) {
                $q->where('activity_name', 'like', '%' . $this->searchActivity . '%');
            });

        } else { // Jika admin
            // Admin mencari berdasarkan nama penanggung jawab (logika lama)
            $query->when($this->filterPj, function ($q) {
                $q->whereHas('personInCharge', function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->filterPj . '%');
                });
            });
        }

        $query->when($this->filterStatus !== '', fn($q) => $q->where('is_active', $this->filterStatus));
            
        $schedules = $query->latest()->paginate(10);

        return view('livewire.schedules.schedule-list', [
            'schedules' => $schedules,
            'users' => User::where('role', 'staf')->orderBy('name')->get() // Mengirim data user untuk dropdown filter
        ])->layout('layouts.main');
    }
}
