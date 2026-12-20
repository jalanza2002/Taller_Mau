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

    /**
     * Get a vehicle dossier with its client and complete repair history.
     */
    public function getDossierById(string $id): Vehicle
    {
        return $this->model->newQuery()
            ->with([
                'client',
                'carRecords' => function ($query) {
                    $query->orderBy('entry_time', 'desc');
                },

                'invoices' => function ($query) {
                    $query->orderBy('invoice_date', 'desc');
                },

                'invoices.user',
                'invoices.details',
            ])
            ->where('vehicle_id', $id)
            ->firstOrFail();
    }
    /**
     * Search vehicles by model,brand or identification number.
     */
    public function search(string $term): Collection
    {
        return $this->model->newQuery()
            ->where(function (Builder $query) use ($term) {
                $query->where('model', 'LIKE', "%{$term}%")
                    ->orWhere('brand', 'LIKE', "%{$term}%")
                    ->orwhere('license_plate', 'LIKE', "%{$term}%");
            })
            ->orderBy('model')
            ->get();
    }
}
