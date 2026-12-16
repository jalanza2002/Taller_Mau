<?php

namespace App\Services\Business;

use App\Models\CarRecord;
use App\Repositories\Business\CarRecordRepository;
use App\Repositories\Business\VehicleRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Enums\RepairStatus;

class CarRecordService
{
    public function __construct(
        protected CarRecordRepository $carRecordRepository,
        protected VehicleRepository $vehicleRepository
    ) {}

    /**
     * Get all vehicles.
     */
    public function getAllVehicles(): Collection
    {
        return $this->vehicleRepository->getAllVehicles();
    }

    /**
     * Get all car records.
     */
    public function getAll(): Collection
    {
        return $this->carRecordRepository->getAllWithVehicle();
    }

    /**
     * Get a car record by its ID.
     */
    public function findById(string $id): CarRecord
    {
        return $this->carRecordRepository->findById($id);
    }

    /**
     * Create a car record.
     */
    public function create(array $data): CarRecord
    {
        return $this->carRecordRepository->create($data);
    }

    /**
     * Update a car record.
     */
    public function update(string $id, array $data): bool
    {
        $carRecord = $this->carRecordRepository->findById($id);

        return $this->carRecordRepository->update($carRecord, $data);
    }

    /**
     * Update the status of a car record.
     */
    public function updateStatus(string $id, string $status): bool
    {
        $carRecord = $this->carRecordRepository->findById($id);

        $repairStatus = RepairStatus::from($status);

        return $this->carRecordRepository->update($carRecord, [
            'status' => $repairStatus,
        ]);
    }

    /**
     * Delete a car record.
     */
    public function delete(string $id): bool
    {
        $carRecord = $this->carRecordRepository->findById($id);

        return $this->carRecordRepository->delete($carRecord);
    }
}
