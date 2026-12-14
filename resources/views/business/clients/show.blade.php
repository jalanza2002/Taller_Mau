@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Detalles del cliente</h2>

            <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                Volver
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                Información del cliente
            </div>

            <div class="card-body">

                <p><strong>Nombre:</strong> {{ $client->name }}</p>
                <p><strong>Identificación:</strong> {{ $client->ID_number }}</p>
                <p><strong>Correo electrónico:</strong> {{ $client->email }}</p>
                <p><strong>Teléfono:</strong> {{ $client->phone ?? 'No disponible' }}</p>

                <hr>

                <h5>Vehículos registrados</h5>

                @forelse($client->vehicles as $vehicle)
                    <div class="border rounded p-3 mb-2">
                        <p><strong>Marca:</strong> {{ $vehicle->brand }}</p>
                        <p><strong>Modelo:</strong> {{ $vehicle->model }}</p>
                        <p><strong>Año:</strong> {{ $vehicle->year }}</p>
                        <p><strong>Placa:</strong> {{ $vehicle->license_plate }}</p>
                    </div>
                @empty
                    <p>Este cliente no tiene vehículos registrados.</p>
                @endforelse

                <a href="{{ route('clients.edit', $client->client_id) }}" class="btn btn-warning mt-3">
                    Editar cliente
                </a>

            </div>
        </div>

    </div>
@endsection
