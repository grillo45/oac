<div>
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Detalle de Beneficios por Persona</h3>
        </div>
        <div class="card-body">
            @if($personas->isNotEmpty())
                @foreach($personas as $persona)
                    <p><strong>Nombre:</strong> {{ $persona->primer_nombre }} {{ $persona->primer_apellido }}</p>
                    <p><strong>Cédula:</strong> {{ $persona->cedula }}</p>
                    <p><strong>Dirección:</strong> {{ $persona->direccion }}</p>
                    <p><strong>Teléfono:</strong> {{ $persona->telefono }}</p>
                    <p><strong>Cargo:</strong> {{ $persona->cargo ?? 'N/A' }}</p>
                    <p><strong>Dependencia:</strong> {{ $persona->dependencia ?? 'N/A' }}</p>
                @endforeach
            @else
                <div class="alert alert-warning">No se encontró la persona.</div>
            @endif

            <h4 class="mt-4">Historial de Asignaciones:</h4>
            @if($asignaciones->isNotEmpty())
                @foreach($asignaciones as $entrega)
                    <div class="card card-secondary mt-3">
                        <div class="card-header">
                            <h5 class="card-title">Asignación #{{ $entrega->id }} - Fecha: {{ $entrega->fecha_entrega->format('d/m/Y') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Beneficio</th>
                                            <th>Cantidad</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($entrega->items as $item)
                                            <tr>
                                                <td>{{ $item->beneficio->descripcion }}</td>
                                                <td>{{ $item->cantidad }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center text-muted">No hay beneficios detallados para esta asignación.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            {{-- ¡CORREGIDO! Botón para generar PDF del ACTA DE ENTREGA --}}
                            <a href="{{ route('reporte.acta', $entrega->id) }}" target="_blank" class="btn btn-sm btn-info mt-2">
                                <i class="fas fa-file-pdf"></i> Generar Acta de Entrega
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-info">No hay asignaciones de beneficios para esta persona.</div>
            @endif
        </div>
    </div>
</div>