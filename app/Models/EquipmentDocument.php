<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class EquipmentDocument extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'equipment_id', 'document_type', 'file_name', 'file_path', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
