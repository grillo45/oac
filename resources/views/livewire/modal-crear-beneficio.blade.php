<!-- Modal para agregar registro beneficios -->
<div wire:ignore.self class="modal fade" id="modalAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form wire:submit.prevent="save"> {{-- Usar .prevent para evitar recarga de página --}}
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Beneficios</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- Campo de Descripción: ocupa todo el ancho --}}
                    <div class="form-group">
                        <label for="beneficio_descripcion">Descripción</label>
                        <input type="text" class="form-control" id="beneficio_descripcion" aria-describedby="beneficio" placeholder="Ingrese el nombre del Beneficio" wire:model.blur='descripcion' onkeyup="this.value = this.value.toUpperCase();">
                        @error('descripcion') <span class="error text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Campo para el Tipo de Beneficio: ocupa todo el ancho --}}
                    <div class="form-group">
                        <label for="tipo_beneficio_nuevo">Tipo de Beneficio</label>
                        <select class="form-control" id="tipo_beneficio_nuevo" wire:model.blur="tipo_beneficio_nuevo">
                            <option value="">Seleccione un tipo</option>
                            {{-- Itera sobre los tipos de beneficio definidos en el componente Livewire --}}
                            @foreach($tiposBeneficio as $tipo)
                                <option value="{{ $tipo }}">{{ $tipo }}</option>
                            @endforeach
                        </select>
                        @error('tipo_beneficio_nuevo') <span class="error text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- El campo de stock NO debe ir aquí, se gestionará en el nuevo componente de inventario --}}

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-info">Guardar</button>
                </div>
            </div>
        </div>
    </form>
</div>