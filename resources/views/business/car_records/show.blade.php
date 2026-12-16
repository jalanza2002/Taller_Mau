@extends('layouts.dashboard')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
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

        {{-- Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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
                            <strong>Kilometraje de entrada:</strong>
                            {{ $carRecord->mileage_km !== null ? number_format($carRecord->mileage_km, 0, ',', '.') . ' km' : 'No registrado' }}
                        </p>

                        <p>
                            <strong>Fecha de salida:</strong>
                            {{ $carRecord->exit_time ? \Carbon\Carbon::parse($carRecord->exit_time)->format('d/m/Y H:i') : 'Pendiente' }}
                        </p>

                        <p class="mb-0">
                            <strong>Estado actual:</strong>

                            @php
                                $status = $carRecord->status->value;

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

            {{-- Update status --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>Actualizar estado de la reparación</strong>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('carrecords.status.update', $carRecord->record_id) }}" method="POST">

                            @csrf
                            @method('PATCH')

                            <div class="row align-items-end g-3">

                                <div class="col-md-8">
                                    <label for="status" class="form-label">
                                        Nuevo estado
                                    </label>

                                    <select name="status" id="status" class="form-select" required>
                                        <option value="pending"
                                            {{ old('status', $status) === 'pending' ? 'selected' : '' }}>
                                            Pendiente
                                        </option>

                                        <option value="in_progress"
                                            {{ old('status', $status) === 'in_progress' ? 'selected' : '' }}>
                                            En reparación
                                        </option>

                                        <option value="completed"
                                            {{ old('status', $status) === 'completed' ? 'selected' : '' }}>
                                            Completado
                                        </option>

                                        <option value="cancelled"
                                            {{ old('status', $status) === 'cancelled' ? 'selected' : '' }}>
                                            Cancelado
                                        </option>
                                    </select>

                                    @error('status')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Guardar estado
                                    </button>
                                </div>

                            </div>
                        </form>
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
