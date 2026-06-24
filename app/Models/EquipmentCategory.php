<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class EquipmentCategory extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'category_name', 'description',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function equipments()
    {
        return $this->hasMany(Equipment::class, 'category_id');
    }
}
