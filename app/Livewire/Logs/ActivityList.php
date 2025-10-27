<?php

namespace App\Livewire\Logs;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;
use App\Models\User;

class ActivityList extends Component
{
    use WithPagination;

    public $filterUser = '';
    public $search = '';

    public function render()
    {
        // Ambil semua user untuk dropdown filter
        $users = User::orderBy('name')->get();

        // Query untuk mengambil data log
        $logs = Activity::with(['causer', 'subject']) // Eager load untuk performa
            ->when($this->search, function ($query, $search) {
                $query->where('description', 'like', '%' . $search . '%');
            })
            ->when($this->filterUser, function ($query, $userId) {
                $query->where('causer_id', $userId);
            })
            ->latest() // Urutkan dari yang terbaru
            ->paginate(15); // Paginasi 15 data per halaman

        return view('livewire.logs.activity-list', [
            'logs' => $logs,
            'users' => $users,
        ])->layout('layouts.main');
    }
}