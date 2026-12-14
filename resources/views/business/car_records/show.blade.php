@extends('layouts.dashboard')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Detalles del registro</h2>
                <p class="text-muted mb-0">
                    Información del ingreso y reparación del vehículo.
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('carrecords.edit', $carRecord->record_id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i>
                    Editar
                </a>

                <a href="{{ route('carrecords.index') }}" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </div>

        <div class="row g-4">

            {{-- Vehicle information --}}
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <strong>Información del vehículo</strong>
                    </div>

                    <div class="card-body">
                        <p>
                            <strong>Marca:</strong>
                            {{ $carRecord->vehicle->brand ?? 'No disponible' }}
                        </p>

                        <p>
                            <strong>Modelo:</strong>
                            {{ $carRecord->vehicle->model ?? 'No disponible' }}
                        </p>

                        <p>
                            <strong>Año:</strong>
                            {{ $carRecord->vehicle->year ?? 'No disponible' }}
                        </p>

                        <p>
                            <strong>Placa:</strong>
                            {{ $carRecord->vehicle->license_plate ?? 'No disponible' }}
                        </p>

                        <p class="mb-0">
                            <strong>Color:</strong>
                            {{ $carRecord->vehicle->color ?? 'No disponible' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Record information --}}
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <strong>Información del registro</strong>
                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Fecha de entrada:</strong>
                            {{ \Carbon\Carbon::parse($carRecord->entry_time)->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            <strong>Fecha de salida:</strong>

                            {{ $carRecord->exit_time ? \Carbon\Carbon::parse($carRecord->exit_time)->format('d/m/Y H:i') : 'Pendiente' }}
                        </p>

                        <p class="mb-0">
                            <strong>Estado:</strong>

                            @php
                                $status = $carRecord->status->value ?? $carRecord->status;

                                $statusLabels = [
                                    'pending' => ['Pendiente', 'warning'],
                                    'in_progress' => ['En reparación', 'primary'],
                                    'completed' => ['Completado', 'success'],
                                    'cancelled' => ['Cancelado', 'danger'],
                                ];

                                $statusInfo = $statusLabels[$status] ?? ['Desconocido', 'secondary'];
                            @endphp

                            <span class="badge bg-{{ $statusInfo[1] }}">
                                {{ $statusInfo[0] }}
                            </span>
                        </p>

                    </div>
                </div>
            </div>

            {{-- Issue description --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>Descripción del problema</strong>
                    </div>

                    <div class="card-body">
                        {{ $carRecord->issue_description ?: 'Sin descripción registrada.' }}
                    </div>
                </div>
            </div>

            {{-- Repair description --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>Descripción de la reparación</strong>
                    </div>

                    <div class="card-body">
                        {{ $carRecord->repair_description ?: 'Sin reparación registrada.' }}
                    </div>
                </div>
            </div>

            {{-- Additional notes --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>Notas adicionales</strong>
                    </div>

                    <div class="card-body">
                        {{ $carRecord->additional_notes ?: 'Sin notas adicionales.' }}
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
