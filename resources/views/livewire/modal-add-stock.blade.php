<!-- Modal para añadir stock a un beneficio existente -->
<div wire:ignore.self class="modal fade" id="modalAddStock" tabindex="-1" role="dialog" aria-labelledby="modalAddStockLabel" aria-hidden="true">
    <form wire:submit.prevent="addStock">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAddStockLabel">Añadir Stock al Beneficio: <span class="text-primary">{{ $beneficioStockDescripcion }}</span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- Campo de Cantidad a Añadir: ocupa todo el ancho --}}
                    <div class="form-group">
                        <label for="cantidad_add_stock">Cantidad a Añadir</label>
                        <input type="number" class="form-control" id="cantidad_add_stock" wire:model.blur="cantidadOperacionStock" min="1" placeholder="Ingrese la cantidad a añadir">
                        @error('cantidadOperacionStock') <span class="error text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Añadir Stock</button>
                </div>
            </div>
        </div>
    </form>
</div>