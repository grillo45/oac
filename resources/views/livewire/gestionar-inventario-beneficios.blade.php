<div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Gestión de Inventario de Beneficios</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Buscar beneficio..." wire:model.live.debounce.300ms="search">
                </div>
                <div class="col-md-3">
                    <select class="form-control" wire:model.live="perPage">
                        <option value="5">5 por página</option>
                        <option value="10">10 por página</option>
                        <option value="20">20 por página</option>
                        <option value="50">50 por página</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Descripción</th>
                            <th>Tipo</th>
                            <th>Stock Actual</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beneficios as $beneficio)
                            <tr>
                                <td>{{ $beneficio->id }}</td>
                                <td>{{ $beneficio->descripcion }}</td>
                                <td>{{ $beneficio->tipo_beneficio }}</td>
                                <td>
                                    <span class="badge badge-{{ $beneficio->stock <= 5 ? 'danger' : 'info' }}">
                                        {{ $beneficio->stock }}
                                    </span>
                                </td>
                                <td>
                                    {{-- Botón para abrir modal de añadir stock --}}
                                    <button class="btn btn-success btn-sm" wire:click="$dispatch('open-add-stock-modal', { beneficioId: {{ $beneficio->id }}, beneficioNombre: '{{ $beneficio->descripcion }}' })" title="Añadir Stock">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    {{-- Botón para abrir modal de restar stock --}}
                                    <button class="btn btn-warning btn-sm" wire:click="$dispatch('open-subtract-stock-modal', { beneficioId: {{ $beneficio->id }}, beneficioNombre: '{{ $beneficio->descripcion }}' })" title="Restar Stock">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No se encontraron beneficios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $beneficios->links() }}
            </div>
        </div>
    </div>

    <!-- Modal para Añadir Stock -->
    <div class="modal fade" id="modalAddStock" tabindex="-1" role="dialog" aria-labelledby="modalAddStockLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAddStockLabel">Añadir Stock a {{ $selectedBeneficioNombre }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeAddStockModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cantidadAdd">Cantidad a Añadir</label>
                        <input type="number" class="form-control" id="cantidadAdd" wire:model.live="cantidad" min="1">
                        @error('cantidad') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeAddStockModal">Cancelar</button>
                    <button type="button" class="btn btn-primary" wire:click="addStock" wire:loading.attr="disabled">Añadir</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Restar Stock -->
    <div class="modal fade" id="modalSubtractStock" tabindex="-1" role="dialog" aria-labelledby="modalSubtractStockLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSubtractStockLabel">Restar Stock de {{ $selectedBeneficioNombre }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeSubtractStockModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cantidadSubtract">Cantidad a Restar</label>
                        <input type="number" class="form-control" id="cantidadSubtract" wire:model.live="cantidad" min="1">
                        @error('cantidad') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="observacionesSubtract">Observaciones (Obligatorio)</label>
                        <textarea class="form-control" id="observacionesSubtract" rows="3" wire:model.live="observaciones" placeholder="Motivo de la resta de stock..."></textarea>
                        @error('observaciones') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeSubtractStockModal">Cancelar</button>
                    <button type="button" class="btn btn-primary" wire:click="subtractStock" wire:loading.attr="disabled">Restar</button>
                </div>
            </div>
        </div>
    </div>

</div>