@extends('layouts.dashboard')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Registros de vehículos</h2>
                <p class="text-muted mb-0">
                    Historial de ingresos y reparaciones de Taller MAU.
                </p>
            </div>

            <a href="{{ route('carrecords.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Registrar vehículo
            </a>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Records table --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Vehículo</th>
                                <th>Placa</th>
                                <th>Entrada</th>
                                <th>Kilometraje</th>
                                <th>Salida</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($carRecords as $carRecord)
                                <tr>
                                    <td>
                                        <strong>
                                            {{ $carRecord->vehicle_brand ?? 'Sin marca' }}
                                            {{ $carRecord->vehicle_model ?? '' }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $carRecord->vehicle_year ?? '' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $carRecord->vehicle_license_plate ?? 'Sin placa' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($carRecord->entry_time)->format('d/m/Y H:i') }}
                                    </td>

                                    <td>
                                        @if ($carRecord->mileage_km !== null)
                                            <strong>{{ number_format($carRecord->mileage_km, 0, ',', '.') }}</strong> km
                                        @else
                                            <span class="text-muted">No registrado</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $carRecord->exit_time ? \Carbon\Carbon::parse($carRecord->exit_time)->format('d/m/Y H:i') : 'Pendiente' }}
                                    </td>

                                    <td>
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
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{ route('carrecords.show', $carRecord->record_id) }}"
                                                class="btn btn-sm btn-outline-info" title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('carrecords.edit', $carRecord->record_id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('carrecords.destroy', $carRecord->record_id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Está seguro de eliminar este registro?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <p class="text-muted mb-0">
                                            No hay registros de vehículos disponibles.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
