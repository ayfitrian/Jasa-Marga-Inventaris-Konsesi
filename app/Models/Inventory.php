<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity; // <-- 1. Tambahkan use statement
use Spatie\Activitylog\LogOptions;           // <-- 2. Tambahkan use statement

class Inventory extends Model
{
    use HasFactory, LogsActivity; // <-- 3. Tambahkan trait LogsActivity
    protected $fillable = [
        'item_name',
        'inventory_code',
        'category_id',
        'specific_location',
        'purchase_date',
        'condition',
        'quantity', 
        'unit',
        'description',
        'photo_path'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['item_name', 'inventory_code', 'condition', 'quantity']) // Catat hanya perubahan pada field ini
            ->logOnlyDirty() // Hanya catat jika ada perubahan
            ->setDescriptionForEvent(fn(string $eventName) => "Data inventaris {$this->item_name} telah di-{$eventName}"); // Deskripsi log
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function surveys()
    {
        return $this->hasMany(Survey::class);
    }
}