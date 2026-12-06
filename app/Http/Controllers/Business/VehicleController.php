<?php

namespace App\Http\Controllers\Business;


use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Services\Business\VehicleService;
use App\Services\Business\ClientService;
use Illuminate\Routing\Controller;

class VehicleController extends Controller
{
    public function __construct(
        private VehicleService $vehicleService,
        private ClientService $clientService
    ) {}

    //get vehicle
    public function index()
    {
        $vehicles = $this->vehicleService->getAll();
        return view('business.vehicles.index', compact('vehicles'));
    }

    //POST vehicle
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', 'uuid', 'exists:client,clients,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer'],
            'license_plate' => ['required', 'string', 'max:20'],
            'chasis_number' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
        ]);
        $this->vehicleService->create($data);
        return redirect()->route('vehicles.index')
            ->with('Creado', 'El vehículo se ha creado correctamente');
    }

    //GET by id
    public function show(Vehicle $vehicle)
    {
        return view('business.vehicles.show', compact('vehicle'));
    }

    //Put vehicle by id
    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer'],
            'license_plate' => ['required', 'string', 'max:20'],
            'chasis_number' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
        ]);
        $this->vehicleService->update($vehicle, $data);
        return redirect()->route('vehicles.index')
            ->with('Actualizado', 'El vehículo se ha actualizado correctamente');
    }

    //Delete vheicle by id

    public function destroy(Vehicle $vehicle)
    {
        $this->vehicleService->delete($vehicle);
        return redirect()->route('vehicles.index')
            ->with('Eliminado', 'El vehículo se ha eliminado correctamente');
    }

    public function create()
    {
        $clients = $this->clientService->getAll();

        return view('business.vehicles.create', compact('clients'));
    }

    public function edit(Vehicle $vehicle)
    {
        $clients = $this->clientService->getAll();

        return view('business.vehicles.edit', compact('vehicle', 'clients'));
    }
}
