@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">

        <h2>Editar vehículo</h2>

        <div class="card mt-3">
            <div class="card-body">

                <form action="{{ route('vehicles.update', $vehicle->vehicle_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Cliente</label>
                        <select name="client_id" class="form-select" required>
                            @foreach ($clients as $client)
                                <option value="{{ $client->client_id }}"
                                    {{ old('client_id', $vehicle->client_id) == $client->client_id ? 'selected' : '' }}>
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Marca</label>
                        <input type="text" name="brand" class="form-control"
                            value="{{ old('brand', $vehicle->brand) }}" required>
                        @error('brand')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text" name="model" class="form-control"
                            value="{{ old('model', $vehicle->model) }}" required>
                        @error('model')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Año</label>
                        <input type="number" name="year" class="form-control" value="{{ old('year', $vehicle->year) }}"
                            required>
                        @error('year')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Placa</label>
                        <input type="text" name="license_plate" class="form-control"
                            value="{{ old('license_plate', $vehicle->license_plate) }}" required>
                        @error('license_plate')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Número de chasis</label>
                        <input type="text" name="chassis_number" class="form-control"
                            value="{{ old('chassis_number', $vehicle->chassis_number) }}" required>
                        @error('chassis_number')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <input type="text" name="color" class="form-control"
                            value="{{ old('color', $vehicle->color) }}" required>
                        @error('color')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Actualizar vehículo
                    </button>

                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                </form>

            </div>
        </div>

    </div>
@endsection
