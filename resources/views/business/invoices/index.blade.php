@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Facturas Registradas</h2>
                <p class="text-muted mb-0">
                    Historial de facturas generadas en Taller MAU.
                </p>
            </div>

            <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                Registrar factura
            </a>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        {{-- Warning message --}}
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('warning') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Número de factura</th>
                                <th>Fecha de emisión</th>
                                <th>Cliente</th>
                                <th>Registrado por</th>
                                <th>Documento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td>
                                        <small class="text-muted">
                                            {{ $invoice->invoice_id }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $invoice->invoice_date?->format('d/m/Y') ?? 'Sin fecha' }}
                                    </td>

                                    <td>
                                        {{ $invoice->client?->name ?? 'Sin cliente' }}
                                    </td>

                                    <td>
                                        {{ $invoice->user?->name ?? 'No disponible' }}
                                    </td>

                                    <td>
                                        @if ($invoice->file_path)
                                            <span class="badge bg-success">
                                                Documento generado
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Pendiente
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            @if ($invoice->file_path)
                                                <a href="{{ Storage::url($invoice->file_path) }}" target="_blank"
                                                    class="btn btn-primary btn-sm">

                                                    @if ($invoice->document_format === \App\ENUMS\DocumentFormat::PDF)
                                                        Descargar PDF
                                                    @else
                                                        Descargar DOCX
                                                    @endif

                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    Documento no disponible
                                                </span>
                                            @endif

                                            <a href="{{ route('invoices.show', $invoice->invoice_id) }}"
                                                class="btn btn-primary btn-sm">
                                                Detalles
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        No hay facturas registradas.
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
