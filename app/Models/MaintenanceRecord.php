<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class MaintenanceRecord extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'equipment_id', 'maintenance_date', 'technician', 'maintenance_type',
        'findings', 'action_taken', 'cost', 'next_schedule', 'attachment', 'remarks',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'next_schedule' => 'date',
            'cost' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
