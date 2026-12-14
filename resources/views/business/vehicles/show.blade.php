@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Detalles del vehículo</h2>

            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                Volver
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                Información del vehículo
            </div>

            <div class="card-body">

                <p><strong>Marca:</strong> {{ $vehicle->brand }}</p>
                <p><strong>Modelo:</strong> {{ $vehicle->model }}</p>
                <p><strong>Año:</strong> {{ $vehicle->year }}</p>
                <p><strong>Placa:</strong> {{ $vehicle->license_plate }}</p>
                <p><strong>Número de chasis:</strong> {{ $vehicle->chassis_number }}</p>
                <p><strong>Color:</strong> {{ $vehicle->color }}</p>

                <hr>

                <h5>Información del cliente</h5>

                <p><strong>Nombre:</strong> {{ $vehicle->client->name ?? 'No disponible' }}</p>
                <p><strong>Identificación:</strong> {{ $vehicle->client->ID_number ?? 'No disponible' }}</p>
                <p><strong>Correo:</strong> {{ $vehicle->client->email ?? 'No disponible' }}</p>
                <p><strong>Teléfono:</strong> {{ $vehicle->client->phone ?? 'No disponible' }}</p>

                <a href="{{ route('vehicles.edit', $vehicle->vehicle_id) }}" class="btn btn-warning">
                    Editar vehículo
                </a>

            </div>
        </div>

    </div>
@endsection
