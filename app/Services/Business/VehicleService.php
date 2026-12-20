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
        return $this->vehicleRepository->getAllVehicles();
    }

    /**
     * Get a vehicle by its ID.
     */
    public function findById(string $id): Vehicle
    {
        return $this->vehicleRepository->findById($id);
    }

    /**
     * Get a vehicle with its complete repair history.
     */
    public function getDossier(string $id): Vehicle
    {
        return $this->vehicleRepository->getDossierById($id);
    }

    /**
     * Search vehicles by license plate,model or brand.
     */
    public function search(string $term): Collection
    {
        return $this->vehicleRepository->search($term);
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
