@extends('layouts.dashboard')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Detalle de factura</h1>

            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                Volver
            </a>
        </div>

        {{-- Información general --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información de la factura</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Número de factura:</strong>
                        <p>{{ $invoice->invoice_id }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Fecha:</strong>
                        <p>{{ $invoice->invoice_date->format('d/m/Y') }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Registrada por:</strong>
                        <p>{{ $invoice->user->name ?? 'No disponible' }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Formato:</strong>
                        <p>{{ strtoupper($invoice->document_format->value) }}</p>
                    </div>

                    <div class="col-12">
                        <strong>Descripción:</strong>
                        <p>{{ $invoice->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información del cliente --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información del cliente</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Nombre:</strong>
                        <p>{{ $invoice->client->name }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Identificación:</strong>
                        <p>{{ $invoice->client->ID_number }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Correo electrónico:</strong>
                        <p>{{ $invoice->client->email }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Teléfono:</strong>
                        <p>{{ $invoice->client->phone ?? 'No disponible' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información del vehículo --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información del vehículo</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Marca:</strong>
                        <p>{{ $invoice->vehicle->brand }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Modelo:</strong>
                        <p>{{ $invoice->vehicle->model }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Año:</strong>
                        <p>{{ $invoice->vehicle->year }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Placa:</strong>
                        <p>{{ $invoice->vehicle->license_plate }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detalles de la factura --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Detalle de servicios y productos</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Descripción</th>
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
                                    <td>₡{{ number_format((float) $detail->unit_price, 2) }}</td>
                                    <td>₡{{ number_format((float) $detail->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th>
                                    ₡{{ number_format((float) $invoice->amount, 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Descargar documento --}}
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>Documento de la factura</h5>
                    <p class="mb-0 text-muted">
                        Descarga el documento generado al registrar la factura.
                    </p>
                </div>

                @if ($invoice->file_path && Storage::disk('public')->exists($invoice->file_path))
                    <a href="{{ Storage::disk('public')->url($invoice->file_path) }}" target="_blank"
                        class="btn btn-primary">

                        Descargar {{ strtoupper($invoice->document_format->value) }}
                    </a>
                @else
                    <span class="text-muted">Documento no disponible</span>
                @endif
            </div>
        </div>

    </div>
@endsection
