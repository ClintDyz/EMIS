<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class EquipmentAssignment extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'equipment_id', 'assigned_to', 'assigned_date', 'returned_date',
        'condition_issued', 'condition_returned', 'status', 'remarks',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'returned_date' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
