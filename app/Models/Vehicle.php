<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Vehicle extends Model
{
    use HasUuids;

    protected $table = 'vehicle';

    protected $primaryKey = 'vehicle_id';

    protected $fillable = [
        'client_id',
        'brand',
        'model',
        'year',
        'license_plate',
        'chassis_number',
        'color',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }
    public function carRecords()
    {
        return $this->hasMany(CarRecord::class, 'vehicle_id', 'vehicle_id');
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'vehicle_id', 'vehicle_id');
    }
}
