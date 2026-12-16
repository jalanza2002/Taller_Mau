@extends('layouts.dashboard')

@section('content')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h2>Editar registro del vehículo</h2>
            <p class="text-muted">
                Actualiza la información del ingreso y reparación del vehículo.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('carrecords.update', $carRecord->record_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-12">
                            <label for="vehicle_id" class="form-label">
                                Vehículo <span class="text-danger">*</span>
                            </label>

                            <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                                <option value="">Seleccione un vehículo</option>

                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->vehicle_id }}"
                                        {{ old('vehicle_id', $carRecord->vehicle_id) == $vehicle->vehicle_id ? 'selected' : '' }}>
                                        {{ $vehicle->brand }}
                                        {{ $vehicle->model }}
                                        ({{ $vehicle->license_plate }})
                                        - Cliente: {{ $vehicle->client_name ?? 'Sin cliente' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="entry_time" class="form-label">
                                Fecha y hora de entrada <span class="text-danger">*</span>
                            </label>

                            <input type="datetime-local" name="entry_time" id="entry_time" class="form-control"
                                value="{{ old('entry_time', $carRecord->entry_time ? \Carbon\Carbon::parse($carRecord->entry_time)->format('Y-m-d\TH:i') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="mileage_km" class="form-label">
                                Kilometraje (km) <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="mileage_km" id="mileage_km" class="form-control"
                                value="{{ old('mileage_km', $carRecord->mileage_km) }}" min="0" step="1"
                                placeholder="Ej. 85000" required>

                            <small class="form-text text-muted">
                                Kilometraje del vehículo al momento de ingresar al taller.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="exit_time" class="form-label">
                                Fecha y hora de salida
                            </label>

                            <input type="datetime-local" name="exit_time" id="exit_time" class="form-control"
                                value="{{ old('exit_time', $carRecord->exit_time ? \Carbon\Carbon::parse($carRecord->exit_time)->format('Y-m-d\TH:i') : '') }}">
                        </div>

                        <div class="col-md-12">
                            <label for="issue_description" class="form-label">
                                Descripción del problema
                            </label>

                            <textarea name="issue_description" id="issue_description" class="form-control" rows="3">{{ old('issue_description', $carRecord->issue_description) }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="repair_description" class="form-label">
                                Descripción de la reparación
                            </label>

                            <textarea name="repair_description" id="repair_description" class="form-control" rows="3">{{ old('repair_description', $carRecord->repair_description) }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="additional_notes" class="form-label">
                                Notas adicionales
                            </label>

                            <textarea name="additional_notes" id="additional_notes" class="form-control" rows="3">{{ old('additional_notes', $carRecord->additional_notes) }}</textarea>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('carrecords.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
