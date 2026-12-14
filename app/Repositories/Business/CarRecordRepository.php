<?php

namespace App\Repositories\Business;

use App\Models\CarRecord;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Collection;

class CarRecordRepository extends Repository
{
    public function __construct()
    {
        parent::__construct(new CarRecord());
    }

    /**
     * Get all car records with their vehicle information.
     */
    public function getAllWithVehicle(): Collection
    {
        return $this->model->newQuery()
            ->leftJoin(
                'vehicle',
                'car_records.vehicle_id',
                '=',
                'vehicle.vehicle_id'
            )
            ->select([
                'car_records.*',
                'vehicle.brand as vehicle_brand',
                'vehicle.model as vehicle_model',
                'vehicle.year as vehicle_year',
                'vehicle.license_plate as vehicle_license_plate',
            ])
            ->orderBy('car_records.entry_time', 'desc')
            ->get();
    }
}
