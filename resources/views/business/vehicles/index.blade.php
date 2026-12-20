@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Vehículos registrados</h2>

            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                Registrar vehículo
            </a>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        {{-- Error message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif
        <div class="card">
            <div class="card-body">

                {{-- Search vehicles --}}
                <form action="{{ route('vehicles.index') }}" method="GET" id="vehicleSearchForm">
                    <div class="input-group mb-3">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="search" name="search" id="vehicleSearch" class="form-control"
                            placeholder="Buscar por marca, modelo o placa..." value="{{ $term ?? '' }}"
                            autocomplete="off">

                        <button type="button" class="btn btn-outline-secondary" id="clearVehicleSearch">
                            Limpiar
                        </button>
                    </div>
                </form>

                <div class="card">
                    <div class="card-body">

                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Marca</th>
                                    <th>Modelo</th>
                                    <th>Año</th>
                                    <th>Placa</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($vehicles as $vehicle)
                                    <tr>
                                        <td>{{ $vehicle->client->name ?? 'Sin cliente' }}</td>
                                        <td>{{ $vehicle->brand }}</td>
                                        <td>{{ $vehicle->model }}</td>
                                        <td>{{ $vehicle->year }}</td>
                                        <td>{{ $vehicle->license_plate }}</td>

                                        <td>
                                            <a href="{{ route('vehicles.show', $vehicle->vehicle_id) }}"
                                                class="btn btn-info btn-sm">
                                                Ver
                                            </a>

                                            <a href="{{ route('vehicles.edit', $vehicle->vehicle_id) }}"
                                                class="btn btn-warning btn-sm">
                                                Editar
                                            </a>

                                            <form action="{{ route('vehicles.destroy', $vehicle->vehicle_id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Desea eliminar este vehículo?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No hay vehículos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        @endsection
        @push('scripts')
            @vite('resources/js/business/vehicles.js')
        @endpush
