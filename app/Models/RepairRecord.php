<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class RepairRecord extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'equipment_id', 'reported_by', 'reported_date', 'issue_description',
        'technician', 'repair_date', 'repair_cost', 'status', 'remarks',
    ];

    protected function casts(): array
    {
        return [
            'reported_date' => 'date',
            'repair_date' => 'date',
            'repair_cost' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
