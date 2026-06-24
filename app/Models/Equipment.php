<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

class Equipment extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $table = 'equipments';

    protected $fillable = [
        'property_no', 'serial_no', 'equipment_name', 'category_id', 'supplier_id',
        'office_id', 'custodian_id', 'brand', 'model', 'specifications',
        'purchase_date', 'acquisition_cost', 'warranty_expiry', 'status', 'qr_code',
        'image', 'remarks',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'acquisition_cost' => 'decimal:2',
            'warranty_expiry' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(EquipmentCategory::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function assignments()
    {
        return $this->hasMany(EquipmentAssignment::class);
    }

    public function maintenanceSchedules()
    {
        return $this->hasMany(MaintenanceSchedule::class);
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function calibrationRecords()
    {
        return $this->hasMany(CalibrationRecord::class);
    }

    public function inspectionRecords()
    {
        return $this->hasMany(InspectionRecord::class);
    }

    public function repairRecords()
    {
        return $this->hasMany(RepairRecord::class);
    }

    public function transfers()
    {
        return $this->hasMany(EquipmentTransfer::class);
    }

    public function disposalRecords()
    {
        return $this->hasMany(DisposalRecord::class);
    }

    public function utilizationLogs()
    {
        return $this->hasMany(EquipmentUtilizationLog::class);
    }

    public function documents()
    {
        return $this->hasMany(EquipmentDocument::class);
    }

    public function qrLogs()
    {
        return $this->hasMany(EquipmentQrLog::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
