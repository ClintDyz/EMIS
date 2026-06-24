<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class CalibrationRecord extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'equipment_id', 'calibration_date', 'calibrated_by', 'certificate_no',
        'result', 'next_due_date', 'attachment',
    ];

    protected function casts(): array
    {
        return [
            'calibration_date' => 'date',
            'next_due_date' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
