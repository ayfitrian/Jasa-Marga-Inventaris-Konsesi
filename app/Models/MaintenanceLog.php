<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'schedule_id',
        'officer_id',
        'execution_date',
        'notes',
        'document_path'
    ];

    public function schedule()
    {
        return $this->belongsTo(MaintenanceSchedule::class, 'schedule_id');
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}