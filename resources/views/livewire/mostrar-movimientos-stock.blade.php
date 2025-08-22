<div>
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Reporte de Movimientos de Stock</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                {{-- Filtro por Búsqueda --}}
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Buscar por observación o beneficio..." wire:model.live.debounce.300ms="search">
                </div>
                {{-- Filtro por Beneficio --}}
                <div class="col-md-4">
                    <select class="form-control" wire:model.live="selectedBeneficio">
                        <option value="">Todos los Beneficios</option>
                        @foreach($beneficiosDisponibles as $beneficio)
                            <option value="{{ $beneficio->id }}">{{ $beneficio->descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Filtro por Tipo de Movimiento --}}
                <div class="col-md-4">
                    <select class="form-control" wire:model.live="selectedTipoMovimiento">
                        @foreach($tiposMovimiento as $tipo)
                            <option value="{{ $tipo }}">{{ str_replace('_', ' ', $tipo) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                {{-- Filtro por Fecha de Inicio --}}
                <div class="col-md-4">
                    <label for="fechaInicio">Fecha Inicio:</label>
                    <input type="date" class="form-control" wire:model.live="fechaInicio" id="fechaInicio">
                </div>
                {{-- Filtro por Fecha Fin --}}
                <div class="col-md-4">
                    <label for="fechaFin">Fecha Fin:</label>
                    <input type="date" class="form-control" wire:model.live="fechaFin" id="fechaFin">
                </div>
                {{-- Paginación por página --}}
                <div class="col-md-4">
                    <label for="perPage">Registros por página:</label>
                    <select class="form-control" wire:model.live="perPage" id="perPage">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            {{-- Botón para Generar PDF --}}
            <div class="row mb-3">
                <div class="col-md-12 text-right">
                    <button class="btn btn-danger" wire:click="generarPdf">
                        <i class="fas fa-file-pdf"></i> Reporte
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Beneficio</th>
                            <th>Cantidad</th>
                            <th>Tipo Movimiento</th>
                            <th>Observaciones</th>
                            <th>Realizado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movimientos as $movimiento)
                            <tr>
                                <td>{{ $movimiento->id }}</td>
                                <td>{{ $movimiento->created_at->format('d-m-Y H:i') }}</td>
                                <td>{{ $movimiento->beneficio->descripcion ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge badge-{{ $movimiento->cantidad_movida > 0 ? 'success' : 'danger' }}">
                                        {{ $movimiento->cantidad_movida }}
                                    </span>
                                </td>
                                <td>{{ str_replace('_', ' ', $movimiento->tipo_movimiento) }}</td>
                                <td>{{ $movimiento->observaciones ?? 'Sin observaciones' }}</td>
                                <td>{{ $movimiento->user->name ?? 'Sistema' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No se encontraron movimientos de stock.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $movimientos->links() }}
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    // Listener para abrir el PDF cuando el evento 'open-stock-movement-pdf' es disparado
    Livewire.on('open-stock-movement-pdf', (event) => {
        const url = event.url;
        window.open(url, '_blank');
    });
</script>
@endpush