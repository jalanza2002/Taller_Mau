<?php

namespace App\Http\Controllers\Business;

use Illuminate\Routing\Controller;
use App\Services\Business\CarRecordService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarRecordController extends Controller
{
    public function __construct(
        private CarRecordService $carRecordService
    ) {}

    // Get all car records
    public function index(): View
    {
        $carRecords = $this->carRecordService->getAll();

        return view('business.car_records.index', compact('carRecords'));
    }

    // Show create form
    public function create(): View
    {
        $vehicles = $this->carRecordService->getAllVehicles();

        return view('business.car_records.create', compact('vehicles'));
    }

    // Create car record
    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicle,vehicle_id'],
            'entry_time' => ['required', 'date'],
            'exit_time' => ['nullable', 'date', 'after_or_equal:entry_time'],
            'issue_description' => ['nullable', 'string'],
            'repair_description' => ['nullable', 'string'],
            'additional_notes' => ['nullable', 'string'],
        ]);

        $this->carRecordService->create($data);

        return redirect()->route('carrecords.index')
            ->with('success', 'El registro del vehículo se ha creado correctamente.');
    }

    // Show car record
    public function show(string $record_id): View
    {
        $carRecord = $this->carRecordService->findById($record_id);

        return view('business.car_records.show', compact('carRecord'));
    }

    // Show edit form
    public function edit(string $record_id): View
    {
        $carRecord = $this->carRecordService->findById($record_id);
        $vehicles = $this->carRecordService->getAllVehicles();

        return view('business.car_records.edit', compact('carRecord', 'vehicles'));
    }

    // Update car record
    public function update(Request $request, string $record_id)
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicle,vehicle_id'],
            'entry_time' => ['required', 'date'],
            'exit_time' => ['nullable', 'date', 'after_or_equal:entry_time'],
            'issue_description' => ['nullable', 'string'],
            'repair_description' => ['nullable', 'string'],
            'additional_notes' => ['nullable', 'string'],
        ]);

        $this->carRecordService->update($record_id, $data);

        return redirect()->route('carrecords.index')
            ->with('success', 'El registro del vehículo se ha actualizado correctamente.');
    }

    // Delete car record
    public function destroy(string $record_id)
    {
        $this->carRecordService->delete($record_id);

        return redirect()->route('carrecords.index')
            ->with('success', 'El registro del vehículo se ha eliminado correctamente.');
    }
}
