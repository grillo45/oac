<!-- Modal para actualizar registro beneficios -->
<div wire:ignore.self class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form wire:submit.prevent="updateConfirmation"> {{-- Usar .prevent para evitar recarga de página --}}
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Beneficios</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- Campo oculto para el ID del beneficio en edición --}}
                    <input type="hidden" wire:model="beneficioEdit.id">

                    {{-- Campo de Descripción: ocupa todo el ancho --}}
                    <div class="form-group">
                        <label for="edit_beneficio_descripcion">Descripción</label>
                        <input type="text" class="form-control" id="edit_beneficio_descripcion" placeholder="Ingrese el nombre del Beneficio" wire:model.blur='beneficioEdit.descripcion' onkeyup="javascript:this.value=this.value.toUpperCase();">
                        @error('beneficioEdit.descripcion') <span class="error text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Campo para el Tipo de Beneficio en edición: ocupa todo el ancho --}}
                    <div class="form-group">
                        <label for="edit_tipo_beneficio">Tipo de Beneficio</label>
                        <select class="form-control" id="edit_tipo_beneficio" wire:model.blur="beneficioEdit.tipo_beneficio">
                            <option value="">Seleccione un tipo</option>
                            @foreach($tiposBeneficio as $tipo)
                                <option value="{{ $tipo }}">{{ $tipo }}</option>
                            @endforeach
                        </select>
                        @error('beneficioEdit.tipo_beneficio') <span class="error text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- El campo de stock NO debe ir aquí --}}

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-info">Actualizar</button>
                </div>
            </div>
        </div>
    </form>
</div>