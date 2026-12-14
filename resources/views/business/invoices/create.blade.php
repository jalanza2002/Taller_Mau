@extends('layouts.dashboard')

@section('content')
    <div class="container">
        <h1>Registrar factura</h1>

        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf

            {{-- Información general --}}
            <h3>Información de la factura</h3>

            <div class="mb-3">
                <label for="client_id">Cliente</label>

                <select name="client_id" id="client_id" class="form-control" required>
                    <option value="">Seleccione un cliente</option>

                    @foreach ($clients as $client)
                        <option value="{{ $client->client_id }}">
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="vehicle_id">Vehículo</label>

                <select name="vehicle_id" id="vehicle_id" class="form-control" required disabled>
                    <option value="">Seleccione primero un cliente</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="invoice_date">Fecha</label>

                <input type="date" name="invoice_date" id="invoice_date" class="form-control" value="{{ date('Y-m-d') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="description">Descripción general</label>

                <textarea name="description" id="description" class="form-control" required></textarea>
            </div>

            <hr>

            {{-- Detalles de la factura --}}
            <h3>Servicios y repuestos</h3>

            <table class="table" id="detailsTable">
                <thead>
                    <tr>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody id="detailsBody">
                    <tr>
                        <td>
                            <input type="text" name="details[0][description]" class="form-control" required>
                        </td>

                        <td>
                            <input type="number" name="details[0][quantity]" class="form-control quantity" min="0.01"
                                step="0.01" value="1" required>
                        </td>

                        <td>
                            <input type="number" name="details[0][unit_price]" class="form-control unit-price"
                                min="0" step="0.01" value="0" required>
                        </td>

                        <td class="subtotal">0.00</td>

                        <td>
                            <button type="button" class="btn btn-danger remove-row">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <button type="button" id="addDetail" class="btn btn-secondary">
                Agregar servicio o repuesto
            </button>

            <h4 class="mt-3">
                Total: ₡<span id="invoiceTotal">0.00</span>
            </h4>

            <hr>

            {{-- Formato del documento --}}
            <div class="mb-3">
                <label for="document_format">Formato del documento</label>

                <select name="document_format" id="document_format" class="form-control" required>
                    @foreach ($documentFormats as $format)
                        <option value="{{ $format->value }}">
                            {{ strtoupper($format->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Registrar factura
            </button>

            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Elements
            const detailsBody = document.getElementById('detailsBody');
            const addDetailButton = document.getElementById('addDetail');
            const invoiceTotal = document.getElementById('invoiceTotal');

            const clientSelect = document.getElementById('client_id');
            const vehicleSelect = document.getElementById('vehicle_id');

            let rowIndex = 1;

            // Load vehicles by client
            clientSelect.addEventListener('change', function() {

                const clientId = this.value;

                vehicleSelect.disabled = true;
                vehicleSelect.innerHTML =
                    '<option value="">Cargando vehículos...</option>';

                if (!clientId) {
                    vehicleSelect.innerHTML =
                        '<option value="">Seleccione primero un cliente</option>';
                    return;
                }

                fetch(`/clients/${encodeURIComponent(clientId)}/vehicles`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error al cargar los vehículos');
                        }

                        return response.json();
                    })
                    .then(vehicles => {

                        vehicleSelect.innerHTML =
                            '<option value="">Seleccione un vehículo</option>';

                        if (vehicles.length === 0) {
                            vehicleSelect.innerHTML =
                                '<option value="">Este cliente no tiene vehículos</option>';
                            return;
                        }

                        vehicles.forEach(vehicle => {

                            const option = document.createElement('option');

                            option.value = vehicle.vehicle_id;

                            option.textContent =
                                `${vehicle.brand} ${vehicle.model} - ${vehicle.license_plate}`;

                            vehicleSelect.appendChild(option);
                        });

                        vehicleSelect.disabled = false;
                    })
                    .catch(error => {

                        console.error(error);

                        vehicleSelect.innerHTML =
                            '<option value="">No se pudieron cargar los vehículos</option>';

                        vehicleSelect.disabled = true;
                    });
            });

            // Calculate invoice total
            function calculateTotal() {

                let total = 0;

                detailsBody.querySelectorAll('tr').forEach(row => {

                    const quantity = parseFloat(
                        row.querySelector('.quantity').value
                    ) || 0;

                    const price = parseFloat(
                        row.querySelector('.unit-price').value
                    ) || 0;

                    const subtotal = quantity * price;

                    row.querySelector('.subtotal').textContent =
                        subtotal.toFixed(2);

                    total += subtotal;
                });

                invoiceTotal.textContent = total.toFixed(2);
            }

            // Add invoice detail
            addDetailButton.addEventListener('click', function() {

                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>
                        <input
                            type="text"
                            name="details[${rowIndex}][description]"
                            class="form-control"
                            required
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            name="details[${rowIndex}][quantity]"
                            class="form-control quantity"
                            min="0.01"
                            step="0.01"
                            value="1"
                            required
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            name="details[${rowIndex}][unit_price]"
                            class="form-control unit-price"
                            min="0"
                            step="0.01"
                            value="0"
                            required
                        >
                    </td>

                    <td class="subtotal">0.00</td>

                    <td>
                        <button
                            type="button"
                            class="btn btn-danger remove-row"
                        >
                            Eliminar
                        </button>
                    </td>
                `;

                detailsBody.appendChild(row);

                rowIndex++;

                calculateTotal();
            });

            // Recalculate when quantity or price changes
            detailsBody.addEventListener('input', function(event) {

                if (
                    event.target.classList.contains('quantity') ||
                    event.target.classList.contains('unit-price')
                ) {
                    calculateTotal();
                }
            });

            // Remove invoice detail
            detailsBody.addEventListener('click', function(event) {

                if (event.target.classList.contains('remove-row')) {

                    const rows = detailsBody.querySelectorAll('tr');

                    if (rows.length > 1) {

                        event.target.closest('tr').remove();

                        calculateTotal();
                    }
                }
            });

            calculateTotal();
        });
    </script>
@endsection
