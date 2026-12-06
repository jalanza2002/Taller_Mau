<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\RepairStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CarRecords extends Model
{
    use HasUuids;

    protected $table = 'car_records';

    protected $primaryKey = 'record_id';

    protected function casts(): array
    {
        return [
            'status' => RepairStatus::class,
        ];
    }

    protected $fillable = [
        'vehicle_id',
        'entry_time',
        'exit_time',
        'issue_description',
        'repair_description',
        'additional_notes',
        'status',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'vehicle_id');
    }
}
