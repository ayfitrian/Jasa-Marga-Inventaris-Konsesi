<?php

namespace App\Livewire\Schedules;

use Livewire\Component;
use App\Models\MaintenanceSchedule;
use App\Models\Inventory;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ScheduleForm extends Component
{
    public ?int $scheduleId = null;
    public string $activityName = '';
    public ?int $inventoryId = null;
    public string $frequency = 'Bulanan';
    public string $startDate = '';
    public ?int $personInChargeId = null;
    public ?bool $isActive = null;

    public function mount(MaintenanceSchedule $schedule)
    {
        if (Gate::denies('admin')) {
            abort(403);
        }

        if ($schedule->exists) {
            $this->scheduleId = $schedule->id;
            $this->activityName = $schedule->activity_name;
            $this->inventoryId = $schedule->inventory_id;
            $this->frequency = $schedule->frequency;
            $this->startDate = $schedule->start_date;
            $this->personInChargeId = $schedule->person_in_charge_id;
            $this->isActive = $schedule->is_active;
        } else {
            $this->startDate = now()->format('Y-m-d');
        }
    }

    protected function rules()
    {
        return [
            'activityName' => 'required|string|max:255',
            'inventoryId' => 'nullable|exists:inventories,id',
            'frequency' => 'required|in:Harian,Mingguan,Bulanan,Triwulanan,Tahunan',
            'startDate' => 'required|date',
            'personInChargeId' => 'required|exists:users,id',
            'isActive' => 'required|boolean',
        ];
    }

    public function save()
    {
        $this->validate();
        
        $schedule = $this->scheduleId ? MaintenanceSchedule::findOrFail($this->scheduleId) : new MaintenanceSchedule();

        $schedule->activity_name = $this->activityName;
        $schedule->inventory_id = $this->inventoryId;
        $schedule->frequency = $this->frequency;
        $schedule->start_date = $this->startDate;
        $schedule->person_in_charge_id = $this->personInChargeId;
        $schedule->is_active = $this->isActive;
        
        $schedule->save();

        session()->flash('message', 'Jadwal pemeliharaan berhasil disimpan.');
        return redirect()->route('schedules.list');
    }

    public function render()
    {
        return view('livewire.schedules.schedule-form', [
            'inventories' => Inventory::orderBy('item_name')->get(),
            'users' => User::orderBy('name')->get(),
        ])->layout('layouts.main');
    }
}