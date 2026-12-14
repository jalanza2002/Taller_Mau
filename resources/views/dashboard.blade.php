@extends('layouts.dashboard')

@section('title', 'Dashboard | Taller MAU')

@section('page-title', 'Panel principal')

@section('content')

    <!-- Welcome -->
    <div class="mb-4">
        <h3>¡Bienvenido a Taller MAU!</h3>

        <p class="text-muted">
            Desde aquí puedes administrar las operaciones del taller.
        </p>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="dashboard-card-icon bg-primary">
                        <i class="bi bi-people"></i>
                    </div>

                    <h6>Clientes</h6>
                    <h3>Administrar clientes</h3>

                    <a href="{{ route('clients.index') }}">
                        Ver clientes
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="dashboard-card-icon bg-success">
                        <i class="bi bi-car-front"></i>
                    </div>

                    <h6>Vehículos</h6>
                    <h3>Administrar vehículos</h3>

                    <a href="{{ route('vehicles.index') }}">
                        Ver vehículos
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="dashboard-card-icon bg-warning">
                        <i class="bi bi-tools"></i>
                    </div>

                    <h6>Registros</h6>
                    <h3>Servicios del taller</h3>

                    <a href="{{ route('carrecords.index') }}">
                        Ver registros
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="dashboard-card-icon bg-danger">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <h6>Facturación</h6>
                    <h3>Administrar facturas</h3>

                    <a href="{{ route('invoices.index') }}">
                        Ver facturas
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick access -->
    <div class="card dashboard-welcome">
        <div class="card-body">
            <h5>Gestión del taller</h5>

            <p class="text-muted">
                Utiliza el menú lateral para acceder a los diferentes
                módulos de Taller MAU.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('clients.create') }}" class="btn btn-dark">
                    <i class="bi bi-person-plus"></i>
                    Nuevo cliente
                </a>

                <a href="{{ route('vehicles.create') }}" class="btn btn-outline-dark">
                    <i class="bi bi-plus-circle"></i>
                    Nuevo vehículo
                </a>

                <a href="{{ route('invoices.create') }}" class="btn btn-outline-dark">
                    <i class="bi bi-file-earmark-plus"></i>
                    Nueva factura
                </a>
            </div>
        </div>
    </div>

@endsection
