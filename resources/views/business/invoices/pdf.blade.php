<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <title>Factura Taller MAU</title>

    <style>
        {!! file_get_contents(resource_path('css/business/invoices.css')) !!}
    </style>
</head>

<body>

    @php
        $subtotal = $invoice->details->sum('subtotal');
        $taxAmount = round($subtotal * 0.13, 2);
        $total = $invoice->amount;
    @endphp

    {{-- Header --}}
    <table class="header">
        <tr>
            <td>
                <h1>TALLER MAU</h1>
                <p>Servicio automotriz</p>
            </td>

            <td class="invoice-title">
                <h2>FACTURA</h2>
                <p><strong>Número:</strong> {{ $invoice->invoice_id }}</p>
                <p>
                    <strong>Fecha:</strong>
                    {{ $invoice->invoice_date->format('d/m/Y') }}
                </p>
            </td>
        </tr>
    </table>

    {{-- Client information --}}
    <div class="section">
        <h3>Información del cliente</h3>

        <table class="info-table">
            <tr>
                <td>
                    <strong>Cliente:</strong>
                    {{ $invoice->client->name }}
                </td>

                <td>
                    <strong>Identificación:</strong>
                    {{ $invoice->client->ID_number }}
                </td>
            </tr>

            <tr>
                <td>
                    <strong>Correo:</strong>
                    {{ $invoice->client->email }}
                </td>

                <td>
                    <strong>Teléfono:</strong>
                    {{ $invoice->client->phone ?? 'No registrado' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- Vehicle information --}}
    <div class="section">
        <h3>Información del vehículo</h3>

        <table class="info-table">
            <tr>
                <td>
                    <strong>Marca:</strong>
                    {{ $invoice->vehicle->brand }}
                </td>

                <td>
                    <strong>Modelo:</strong>
                    {{ $invoice->vehicle->model }}
                </td>
            </tr>

            <tr>
                <td>
                    <strong>Año:</strong>
                    {{ $invoice->vehicle->year }}
                </td>

                <td>
                    <strong>Placa:</strong>
                    {{ $invoice->vehicle->license_plate }}
                </td>
            </tr>
        </table>
    </div>

    {{-- Description --}}
    <div class="section">
        <h3>Descripción del servicio</h3>
        <p>{{ $invoice->description }}</p>
    </div>

    {{-- Invoice details --}}
    <div class="section">
        <h3>Detalle de servicios y repuestos</h3>

        <table class="details-table">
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

                        <td>{{ number_format($detail->quantity, 2) }}</td>

                        <td class="text-right">
                            ₡{{ number_format($detail->unit_price, 2) }}
                        </td>

                        <td class="text-right">
                            ₡{{ number_format($detail->subtotal, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Invoice totals --}}
    <div class="total">
        <p>
            Subtotal: ₡{{ number_format($subtotal, 2) }}
        </p>

        <p>
            IVA (13%): ₡{{ number_format($taxAmount, 2) }}
        </p>

        <h3>
            Total: ₡{{ number_format($total, 2) }}
        </h3>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Gracias por confiar en Taller MAU.</p>
        <p>Documento generado electrónicamente.</p>
    </div>

</body>

</html>
