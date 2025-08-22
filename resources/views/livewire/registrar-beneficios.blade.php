<div>
    <!-- SweetAlert2 CDN para notificaciones -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="card card-info bg-light shadow rounded-lg p-3">
        
        <div class="card-header">
            <h3 class="card-title">Listado de Beneficios</h3>
            <div class="card-tools">
                {{-- Botón para abrir modal de Nuevo Beneficio, ajustado para móvil --}}
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalAdd">
                    <i class="fa fa-plus"></i>
                    <span class="d-none d-sm-inline">Nuevo Beneficio</span> {{-- Oculta texto en pantallas muy pequeñas --}}
                </button>
            </div>
        </div>
        
        <div class="card-body">    
            <div class="row mb-3">
                {{-- Campo de búsqueda: ocupa todo el ancho en móviles, mitad en md y más --}}
                <div class="col-12 col-md-6 mb-2 mb-md-0"> {{-- Añadido mb-2 para espacio en móvil --}}
                    <div class="input-group input-group-sm">
                        <input type="text" name="table_search" class="form-control float-right" placeholder="Buscar por descripción..." wire:model.live.debounce.300ms='search' onkeyup="javascript:this.value=this.value.toUpperCase();">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                {{-- Selector de filtro por tipo: ocupa todo el ancho en móviles, mitad en md y más --}}
                <div class="col-12 col-md-6">
                    <div class="input-group input-group-sm">
                        <select wire:model.live="filter_tipo_beneficio" class="form-control float-right">
                            <option value="">Todos los Tipos</option>
                            @foreach($tiposBeneficio as $tipo)
                                <option value="{{ $tipo }}">{{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            {{-- Tabla de Beneficios: Envuelto en table-responsive para scroll horizontal en móviles --}}
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Tipo</th> {{-- Texto más corto para móvil --}}
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beneficios as $beneficio)
                            <tr wire:key="beneficio-{{$beneficio->id}}">
                                <td>{{$beneficio->descripcion}}</td>
                                <td>{{$beneficio->tipo_beneficio}}</td>
                                <td>
                                    @can('beneficios.edit')
                                    <button type="button" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Editar" data-toggle="modal" data-target="#modalEdit" wire:click="edit({{$beneficio->id}})">
                                        <i class="fa fa-lg fa-fw fa-pen"></i>
                                    </button>
                                    @endcan
                                    @can('beneficios.destroy')
                                    <button type="button" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Eliminar" wire:click="deleteConfirmation({{ $beneficio->id }})">
                                        <i class="fa fa-lg fa-fw fa-trash"></i>
                                    </button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No hay beneficios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>       
        </div>    
        <div class="card-footer mt-4">
            {{ $beneficios->links() }}                      
        </div>
    </div>    

    {{-- Se incluyen los modales de creación y actualización de beneficios --}}
    @include('livewire.modal-crear-beneficio')
    @include('livewire.modal-actualizar-beneficio')
    {{-- Los modales de stock ya no se incluyen aquí, se usarán en el nuevo componente de inventario --}}

</div>

{{-- Script para manejar SweetAlert2 y modales --}}
<script>
    // Evento para mostrar confirmación de actualización con SweetAlert
    Livewire.on('show-update-register', () => {
        Swal.fire({
            title: '¿Estás seguro?', text: '¡Se actualizará el beneficio!', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#3085d6', cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, actualizar!', cancelButtonText: 'Cancelar'
        }).then((result) => { if (result.isConfirmed) { Livewire.dispatch('updateConfirmed'); } });
    });
    // Evento para mostrar mensaje de éxito al actualizar con SweetAlert
    Livewire.on('update-register', () => {
        Swal.fire({ icon: 'success', title: '¡Actualizado!', text: 'El beneficio ha sido actualizado correctamente.', showConfirmButton: false, timer: 2000 });
        $('#modalEdit').modal('hide'); // Cierra el modal de edición
    });
    // Evento para mostrar mensaje de éxito al añadir con SweetAlert
    Livewire.on('show-add-register', () => {
        Swal.fire({ icon: 'success', title: '¡Guardado!', text: 'El beneficio ha sido registrado correctamente.', showConfirmButton: false, timer: 2000 });
        $('#modalAdd').modal('hide'); // Cierra el modal de creación
    });
    // Evento para mostrar confirmación de eliminación con SweetAlert
    Livewire.on('show-delete-confirmation', () => {
        Swal.fire({
            title: '¿Estás seguro?', text: '¡No podrás revertir esto!', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar!', cancelButtonText: 'Cancelar'
        }).then((result) => { if (result.isConfirmed) { Livewire.dispatch('deleteConfirmed'); } });
    });
    // Evento para mostrar mensaje de éxito al eliminar con SweetAlert
    Livewire.on('delete-register', () => {
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: 'El beneficio ha sido eliminado correctamente.',
            showConfirmButton: false,
            timer: 2000
        });
    });

    // Escuchar el evento 'edit' despachado desde Livewire para mostrar el modal de edición
    Livewire.on('edit', () => { $('#modalEdit').modal('show'); });
    // Escuchar el evento 'update-register' para cerrar el modal de edición si la actualización fue exitosa
    Livewire.on('update-register', () => { $('#modalEdit').modal('hide'); });
    // Escuchar el evento 'show-add-register' para cerrar el modal de añadir si el guardado fue exitoso
    Livewire.on('show-add-register', () => { $('#modalAdd').modal('hide'); });
</script>