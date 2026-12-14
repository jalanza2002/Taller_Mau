<?php

namespace App\Repositories\Business;

use App\Models\Vehicle;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @method Builder<Vehicle> query()
 * @method Collection<int, Vehicle> getAll(array|string $columns = ['*'])
 * @method Vehicle findById(mixed $id, array|string $relations = [], array|string $columns = ['*'])
 * @method Vehicle create(array $data)
 * @method bool update(Vehicle $model, array $data = [])
 * @method bool delete(Vehicle $model, bool $forceDelete = false)
 */
class VehicleRepository extends Repository
{
    public function __construct()
    {
        parent::__construct(new Vehicle());
    }

    /**
     * Get all vehicles with their client information.
     */
    public function getAllVehicles(): Collection
    {
        return $this->model->newQuery()
            ->leftJoin(
                'client',
                'vehicle.client_id',
                '=',
                'client.client_id'
            )
            ->select([
                'vehicle.*',
                'client.name as client_name',
            ])
            ->get();
    }
}
