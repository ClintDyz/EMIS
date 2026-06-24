<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class Notification extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'equipment_id', 'title', 'message', 'due_date', 'notification_type', 'is_read',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'is_read' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
