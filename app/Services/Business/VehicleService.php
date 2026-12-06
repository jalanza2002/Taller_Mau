<?php

namespace App\Services\Business;

use App\Models\Vehicle;
use App\Repositories\Business\VehicleRepository;
use Illuminate\Database\Eloquent\Collection;

class VehicleService
{
    public function __construct(
        protected VehicleRepository $vehicleRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->vehicleRepository
            ->query()
            ->leftJoin('client', 'vehicle.client_id', '=', 'client.client_id')
            ->select('vehicle.*', 'client.name as client_name')
            ->get();
    }

    /**
     * Get a vehicle by its ID.
     */
    public function findById(string $id): Vehicle
    {
        return $this->vehicleRepository->findById($id);
    }

    /**
     * Create a vehicle.
     */
    public function create(array $data): Vehicle
    {
        return $this->vehicleRepository->create($data);
    }

    /**
     * Update a vehicle.
     */
    public function update(Vehicle $vehicle, array $data): bool
    {
        return $this->vehicleRepository->update($vehicle, $data);
    }

    /**
     * Delete a vehicle.
     */
    public function delete(Vehicle $vehicle): bool
    {
        return $this->vehicleRepository->delete($vehicle);
    }
}
