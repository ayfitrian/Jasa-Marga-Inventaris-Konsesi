<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Survey extends Model
{
    use HasFactory, LogsActivity;
    protected $fillable = [
        'inventory_id',
        'reporter_id',
        'report_date',
        'report_type',
        'description',
        'attachment_path',
        'priority',
        'status',
        'action_notes'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['report_type', 'priority', 'status', 'action_notes'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(function(string $eventName) {
                // Mengambil nama barang dari relasi untuk deskripsi yang lebih jelas
                $itemName = $this->inventory->item_name ?? 'N/A';
                return "Laporan survey untuk '{$itemName}' telah di-{$eventName}";
            });
    }
    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    
}