<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MaintenanceSchedule extends Model
{
    use HasFactory, LogsActivity;
    protected $fillable = [
        'activity_name',
        'inventory_id',
        'frequency',
        'start_date',
        'person_in_charge_id',
        'is_active'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['activity_name', 'frequency', 'person_in_charge_id', 'is_active'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Jadwal '{$this->activity_name}' telah di-{$eventName}");
    }
    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function personInCharge()
    {
        return $this->belongsTo(User::class, 'person_in_charge_id');
    }

    public function logs()
    {
        return $this->hasMany(MaintenanceLog::class, 'schedule_id');
    }
}