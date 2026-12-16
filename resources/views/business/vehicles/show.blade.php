@extends('layouts.dashboard')

@section('content')
    @php
        $statusLabels = [
            'pending' => ['label' => 'Pendiente', 'class' => 'warning'],
            'in_progress' => ['label' => 'En reparación', 'class' => 'primary'],
            'completed' => ['label' => 'Completado', 'class' => 'success'],
            'cancelled' => ['label' => 'Cancelado', 'class' => 'danger'],
        ];
    @endphp

    <div class="container mt-4">

        {{-- Encabezado --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Expediente del vehículo</h2>
                <p class="text-muted mb-0">
                    Historial e información general del vehículo.
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('vehicles.edit', $vehicle->vehicle_id) }}" class="btn btn-warning">
                    Editar vehículo
                </a>

                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </div>

        {{-- Mensajes --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Información del vehículo --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información del vehículo</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Marca:</strong> {{ $vehicle->brand }}</p>
                        <p><strong>Modelo:</strong> {{ $vehicle->model }}</p>
                        <p><strong>Año:</strong> {{ $vehicle->year }}</p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Placa:</strong> {{ $vehicle->license_plate }}</p>
                        <p><strong>Número de chasis:</strong> {{ $vehicle->chassis_number }}</p>
                        <p><strong>Color:</strong> {{ $vehicle->color }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información del cliente --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información del propietario</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p>
                            <strong>Nombre:</strong>
                            {{ $vehicle->client->name ?? 'No disponible' }}
                        </p>

                        <p>
                            <strong>Identificación:</strong>
                            {{ $vehicle->client->ID_number ?? 'No disponible' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p>
                            <strong>Correo:</strong>
                            {{ $vehicle->client->email ?? 'No disponible' }}
                        </p>

                        <p>
                            <strong>Teléfono:</strong>
                            {{ $vehicle->client->phone ?? 'No disponible' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Historial de reparaciones --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Historial de reparaciones</h5>

                <span class="badge bg-secondary">
                    {{ $vehicle->carRecords->count() }} registros
                </span>
            </div>

            <div class="card-body">

                @forelse ($vehicle->carRecords as $record)
                    @php
                        $status = $record->status instanceof \BackedEnum ? $record->status->value : $record->status;

                        $statusInfo = $statusLabels[$status] ?? [
                            'label' => 'Desconocido',
                            'class' => 'secondary',
                        ];
                    @endphp

                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                            <h6 class="mb-2">
                                Reparación #{{ $loop->iteration }}
                            </h6>

                            <span class="badge bg-{{ $statusInfo['class'] }}">
                                {{ $statusInfo['label'] }}
                            </span>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <p>
                                    <strong>Fecha de entrada:</strong>
                                    {{ $record->entry_time?->format('d/m/Y H:i') ?? 'No disponible' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <p>
                                    <strong>Fecha de salida:</strong>
                                    {{ $record->exit_time?->format('d/m/Y H:i') ?? 'Pendiente' }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <p>
                            <strong>Problema reportado:</strong><br>
                            {{ $record->issue_description ?: 'Sin descripción registrada.' }}
                        </p>

                        <p>
                            <strong>Trabajo realizado:</strong><br>
                            {{ $record->repair_description ?: 'Sin información registrada.' }}
                        </p>

                        @if ($record->additional_notes)
                            <p>
                                <strong>Observaciones:</strong><br>
                                {{ $record->additional_notes }}
                            </p>
                        @endif

                        <div class="text-end">
                            <a href="{{ route('carrecords.show', $record->record_id) }}"
                                class="btn btn-outline-primary btn-sm">
                                Ver registro completo
                            </a>
                        </div>

                    </div>

                @empty
                    <div class="alert alert-info mb-0">
                        Este vehículo todavía no tiene registros de reparación.
                    </div>
                @endforelse

                {{-- Historial de facturas --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Historial de facturas</h5>

                        <span class="badge bg-secondary">
                            {{ $vehicle->invoices->count() }} facturas
                        </span>
                    </div>

                    <div class="card-body">

                        @forelse ($vehicle->invoices as $invoice)
                            @php
                                $subtotal = $invoice->details->sum(function ($detail) {
                                    return (float) $detail->quantity * (float) $detail->unit_price;
                                });

                                // El total almacenado ya incluye el IVA del 13%.
                                $taxAmount = (float) $invoice->amount - $subtotal;

                                $format =
                                    $invoice->document_format instanceof \BackedEnum
                                        ? $invoice->document_format->value
                                        : $invoice->document_format;
                            @endphp

                            <div class="border rounded p-3 mb-3">

                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                    <div>
                                        <h6 class="mb-1">
                                            Factura #{{ $loop->iteration }}
                                        </h6>

                                        <small class="text-muted">
                                            {{ $invoice->invoice_date?->format('d/m/Y') ?? 'Fecha no disponible' }}
                                        </small>
                                    </div>

                                    <span class="badge bg-info text-dark">
                                        {{ strtoupper($format ?? 'N/D') }}
                                    </span>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <strong>Registrada por:</strong>
                                        <p>{{ $invoice->user->name ?? 'No disponible' }}</p>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <strong>Descripción:</strong>
                                        <p>{{ $invoice->description }}</p>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Concepto</th>
                                                <th>Cantidad</th>
                                                <th>Precio unitario</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($invoice->details as $detail)
                                                <tr>
                                                    <td>{{ $detail->description }}</td>
                                                    <td>{{ $detail->quantity }}</td>
                                                    <td>
                                                        ₡{{ number_format((float) $detail->unit_price, 2) }}
                                                    </td>
                                                    <td>
                                                        ₡{{ number_format((float) $detail->quantity * (float) $detail->unit_price, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-end">
                                    <p class="mb-1">
                                        <strong>Subtotal:</strong>
                                        ₡{{ number_format($subtotal, 2) }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>IVA (13%):</strong>
                                        ₡{{ number_format($taxAmount, 2) }}
                                    </p>

                                    <h6>
                                        Total:
                                        ₡{{ number_format((float) $invoice->amount, 2) }}
                                    </h6>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-end gap-2 flex-wrap">

                                    <a href="{{ route('invoices.show', $invoice->invoice_id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        Ver factura
                                    </a>

                                    @if ($invoice->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($invoice->file_path))
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($invoice->file_path) }}"
                                            target="_blank" class="btn btn-primary btn-sm">
                                            Descargar {{ strtoupper($format) }}
                                        </a>
                                    @else
                                        <span class="text-muted small align-self-center">
                                            Documento no disponible
                                        </span>
                                    @endif

                                </div>

                            </div>

                        @empty
                            <div class="alert alert-info mb-0">
                                Este vehículo todavía no tiene facturas registradas.
                            </div>
                        @endforelse

                    </div>
                </div>


            </div>
        </div>

    </div>
@endsection
