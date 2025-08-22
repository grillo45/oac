<!-- Modal para restar stock (reportar daño/pérdida) -->
<div wire:ignore.self class="modal fade" id="modalSubtractStock" tabindex="-1" role="dialog" aria-labelledby="modalSubtractStockLabel" aria-hidden="true">
    <form wire:submit.prevent="subtractStock">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSubtractStockLabel">Restar Stock (Daño/Pérdida) del Beneficio: <span class="text-warning">{{ $beneficioStockDescripcion }}</span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cantidad_subtract_stock">Cantidad a Restar</label>
                        <input type="number" class="form-control" id="cantidad_subtract_stock" wire:model.blur="cantidadOperacionStock" min="1" placeholder="Ingrese la cantidad a restar">
                        @error('cantidadOperacionStock') <span class="error text-danger">{{ $message }}</span> @enderror
                    </div>
                    {{-- Opcional: Aquí podrías añadir un campo para la razón de la pérdida --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Restar Stock</button>
                </div>
            </div>
        </div>
    </form>
</div>