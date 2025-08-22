@extends('adminlte::page')

@section('title', 'Dashboard')

@section('css')
    {{-- Puedes añadir CSS personalizado aquí si lo necesitas --}}
@stop

@section('content_header')
    <h1>Resumen del Sistema</h1>
@stop

@section('content')
    <div class="row">
        {{-- Tarjeta: Inventario de Alimento (Bolsas) - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $totalAlimentoStock }}" text="Alimento en Stock (Bolsas)" icon="fas fa-utensils"
                theme="info" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Inventario de Pollo - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $totalPolloStock }}" text="Pollo en Stock (Unidades)" icon="fas fa-drumstick-bite"
                theme="success" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Inventario de Mortadela - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $totalMortadelaStock }}" text="Mortadela en Stock (Unidades)" icon="fas fa-bacon"
                theme="warning" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Personas Atendidas en el Mes - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $personasAtendidasMes }}" text="Personas Atendidas (Mes Actual)" icon="fas fa-users"
                theme="primary" /> {{-- Eliminados url y url-text --}}
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12">
            <h2>Beneficios Entregados (Total)</h2>
        </div>
    </div>

    <div class="row">
        {{-- Tarjeta: Alimento Entregado - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $alimentoEntregado }}" text="Alimento Entregado (Bolsas)" icon="fas fa-box-open"
                theme="secondary" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Pollo Entregado - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $polloEntregado }}" text="Pollo Entregado (Unidades)" icon="fas fa-boxes"
                theme="info" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Mortadela Entregada - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $mortadelaEntregado }}" text="Mortadela Entregada (Unidades)" icon="fas fa-cubes"
                theme="success" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Medicamentos Entregados - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $medicamentosEntregado }}" text="Medicamentos Entregados" icon="fas fa-pills"
                theme="danger" /> {{-- Eliminados url y url-text --}}
        </div>
        
        {{-- Tarjeta: Insumos Médicos Entregados - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $insumoMedicoEntregado }}" text="Insumos Médicos Entregados" icon="fas fa-band-aid"
                theme="dark" /> {{-- Eliminados url y url-text --}}
        </div>

        {{-- Tarjeta: Equipos Médicos Entregados - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $equiposMedicoEntregado }}" text="Equipos Médicos Entregados" icon="fas fa-x-ray"
                theme="primary" /> {{-- Eliminados url y url-text --}}
        </div>
    </div>

    <div class="row mt-4">
        {{-- Tarjeta: Total de Personas Registradas - SOLO LECTURA --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <x-adminlte-small-box title="{{ $totalPersonasRegistradas }}" text="Personas Registradas en el Sistema" icon="fas fa-user-plus"
                theme="info" /> {{-- Eliminados url y url-text --}}
        </div>
    </div>

    {{-- Puedes mantener o eliminar tus small-box de ejemplo si ya no son necesarios --}}
    <div class="row">
        @can('admin.users.index')
            <div class="col-md-4">
                <x-adminlte-small-box title="3" text="Personas Beneficiadas (Ejemplo)" icon="fas fa-user-plus"
                                      theme="primary" url="#" url-text=" " />
            </div>
        @endcan
        @can('admin.roles.index')
            <div class="col-md-4">
                <x-adminlte-small-box title="3" text="Beneficios Otorgados (Ejemplo)" icon="fas fa-users-cog"
                                      theme="warning" url="#" url-text=" " />
            </div>
        @endcan
    </div>
@stop

@section('js')
    <script>
        console.log('Dashboard cargado en modo solo lectura.');
    </script>
@stop