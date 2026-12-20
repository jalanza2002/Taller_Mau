<?php

namespace App\Http\Controllers\Business;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Services\Business\VehicleService;
use App\Services\Business\ClientService;
use Illuminate\Routing\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Throwable;

class VehicleController extends Controller
{
    public function __construct(
        private VehicleService $vehicleService,
        private ClientService $clientService
    ) {}

    // Get all vehicles or search vehicles
    public function index(Request $request)
    {
        try {
            $term = trim($request->query('search', ''));

            $vehicles = $term !== ''
                ? $this->vehicleService->search($term)
                : $this->vehicleService->getAll();

            return view('business.vehicles.index', compact('vehicles'));
        } catch (Throwable $e) {
            Log::error('Error retrieving vehicles: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'No fue posible cargar los vehículos.');
        }
    }

    // Show vehicle creation form
    public function create()
    {
        try {
            $clients = $this->clientService->getAll();

            return view('business.vehicles.create', compact('clients'));
        } catch (Throwable $e) {
            Log::error('Error loading vehicle creation form: ' . $e->getMessage());

            return redirect()->route('vehicles.index')
                ->with('error', 'No fue posible cargar el formulario de vehículos.');
        }
    }

    // Store vehicle
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', 'uuid', 'exists:client,client_id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer'],
            'license_plate' => ['required', 'string', 'max:20'],
            'chassis_number' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
        ]);

        try {
            $this->vehicleService->create($data);

            return redirect()->route('vehicles.index')
                ->with('success', 'El vehículo se ha creado correctamente.');
        } catch (QueryException $e) {
            Log::error('Database error creating vehicle: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'No fue posible registrar el vehículo. Verifique los datos e inténtelo nuevamente.');
        } catch (Throwable $e) {
            Log::error('Unexpected error creating vehicle: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error inesperado al registrar el vehículo.');
        }
    }

    // Show vehicle dossier
    public function show(Vehicle $vehicle)
    {
        try {
            $vehicle = $this->vehicleService->getDossier(
                $vehicle->vehicle_id
            );

            return view('business.vehicles.show', compact('vehicle'));
        } catch (Throwable $e) {
            Log::error('Error retrieving vehicle dossier: ' . $e->getMessage());

            return redirect()->route('vehicles.index')
                ->with('error', 'No fue posible cargar el expediente del vehículo.');
        }
    }

    // Show vehicle editing form
    public function edit(Vehicle $vehicle)
    {
        try {
            $clients = $this->clientService->getAll();

            return view('business.vehicles.edit', compact('vehicle', 'clients'));
        } catch (Throwable $e) {
            Log::error('Error loading vehicle edit form: ' . $e->getMessage());

            return redirect()->route('vehicles.index')
                ->with('error', 'No fue posible cargar el formulario de edición.');
        }
    }

    // Update vehicle
    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer'],
            'license_plate' => ['required', 'string', 'max:20'],
            'chassis_number' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
        ]);

        try {
            $this->vehicleService->update($vehicle, $data);

            return redirect()->route('vehicles.index')
                ->with('success', 'El vehículo se ha actualizado correctamente.');
        } catch (QueryException $e) {
            Log::error('Database error updating vehicle: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'No fue posible actualizar el vehículo. Verifique los datos.');
        } catch (Throwable $e) {
            Log::error('Unexpected error updating vehicle: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error inesperado al actualizar el vehículo.');
        }
    }

    // Delete vehicle
    public function destroy(Vehicle $vehicle)
    {
        try {
            $this->vehicleService->delete($vehicle);

            return redirect()->route('vehicles.index')
                ->with('success', 'El vehículo se ha eliminado correctamente.');
        } catch (QueryException $e) {
            Log::error('Database error deleting vehicle: ' . $e->getMessage());

            return redirect()->route('vehicles.index')
                ->with('error', 'No se puede eliminar el vehículo porque tiene registros relacionados.');
        } catch (Throwable $e) {
            Log::error('Unexpected error deleting vehicle: ' . $e->getMessage());

            return redirect()->route('vehicles.index')
                ->with('error', 'Ocurrió un error inesperado al eliminar el vehículo.');
        }
    }
}
