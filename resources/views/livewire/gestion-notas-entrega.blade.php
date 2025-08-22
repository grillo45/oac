<div>
    <!-- Sección de Búsqueda y Filtro -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Buscar Notas de Entrega</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-8 offset-sm-2">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" wire:model.live.debounce.300ms="search" placeholder="Buscar por contenido, persona o beneficio...">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Formulario para Crear/Editar Nota de Entrega -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ $modoEdicion ? 'Editar Nota de Entrega' : 'Registrar Nueva Nota de Entrega' }}</h3>
        </div>
        <form wire:submit="saveNotaEntrega" class="form-horizontal">
            <div class="card-body">
                <div class="row">
                    <!-- Fecha de Emisión -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="fecha_emision">Fecha de Emisión</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                </div>
                                <input type="date" class="form-control" id="fecha_emision" wire:model="fecha_emision">
                            </div>
                            @error('fecha_emision') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- Fecha Efectiva de Beneficio -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="fecha_efectiva_beneficio">Fecha Efectiva de Entrega</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                </div>
                                <input type="date" class="form-control" id="fecha_efectiva_beneficio" wire:model="fecha_efectiva_beneficio">
                            </div>
                            @error('fecha_efectiva_beneficio') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Selector de Persona -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="persona_id">Persona</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model="persona_id">
                                    <option value="">Seleccione una Persona</option>
                                    @foreach ($personas as $persona)
                                        <option value="{{ $persona->id }}">{{ $persona->primer_apellido }} {{ $persona->primer_nombre }} (C.I: {{ $persona->cedula }})</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('persona_id') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- Selector de Beneficio -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="beneficio_id">Beneficio</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-gift"></i></span>
                                </div>
                                <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model="beneficio_id">
                                    <option value="">Seleccione un Beneficio</option>
                                    @foreach ($beneficios as $beneficio)
                                        <option value="{{ $beneficio->id }}">{{ $beneficio->descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('beneficio_id') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Cantidad Entregada -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="cantidad_entregada">Cantidad Entregada</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                                </div>
                                <input type="number" class="form-control" id="cantidad_entregada" wire:model="cantidad_entregada" min="0">
                            </div>
                            @error('cantidad_entregada') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- Firmante -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="firmante">Firmante</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                </div>
                                <input type="text" class="form-control" id="firmante" wire:model="firmante" onkeyup="this.value = this.value.toUpperCase();">
                            </div>
                            @error('firmante') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Observaciones Adicionales -->
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="observaciones_adicionales">Observaciones Adicionales</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-comment-alt"></i></span>
                                </div>
                                <textarea class="form-control" id="observaciones_adicionales" wire:model="observaciones_adicionales" rows="3"></textarea>
                            </div>
                            @error('observaciones_adicionales') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save"></i> {{ $modoEdicion ? 'Actualizar' : 'Guardar' }}
                </button>
                <button type="button" class="btn btn-default float-right" wire:click="resetForm">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>

    <!-- Sección de Listado de Notas de Entrega -->
    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title">Listado de Notas de Entrega</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha Emisión</th>
                            <th>Persona</th>
                            <th>Beneficio</th>
                            <th>Cantidad</th>
                            <th>Observaciones</th>
                            <th>Firmante</th>
                            <th style="width: 150px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notasEntrega as $nota)
                            <tr>
                                <td>{{ $nota->id }}</td>
                                <td>{{ $nota->fecha_emision->format('d/m/Y') }}</td>
                                <td>{{ $nota->persona->primer_nombre }} {{ $nota->persona->primer_apellido }} (C.I: {{ $nota->persona->cedula }})</td>
                                <td>{{ $nota->beneficio->descripcion }}</td>
                                <td>{{ $nota->cantidad_entregada ?? 'N/A' }}</td>
                                <td>{{ Str::limit($nota->contenido, 50) }}</td>
                                <td>{{ $nota->firmante }}</td>
                                <td>
                                    <button wire:click="edit({{ $nota->id }})" class="btn btn-sm btn-primary" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="$dispatch('confirmDelete', {{ $nota->id }})" class="btn btn-sm btn-danger" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <a href="#" wire:click.prevent="downloadPdf({{ $nota->id }})" class="btn btn-sm btn-success" title="Descargar PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No se encontraron notas de entrega.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            {{ $notasEntrega->links() }}
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Está seguro de que desea eliminar esta Nota de Entrega? Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" wire:click="deleteNotaEntrega({{ $this->notaEntregaIdToDelete }})" data-dismiss="modal">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Inicializar Select2 para los selectores de Livewire
    $(document).ready(function() {
        $('.select2').select2();

        // Escuchar cambios en los selectores de Livewire y actualizar Select2
        // Esto es crucial para que Livewire y Select2 trabajen juntos
        Livewire.on('select2-updated', () => {
            $('.select2').select2();
        });

        // Asegurarse de que Select2 se actualice cuando los modelos de Livewire cambien
        $('.select2').on('change', function (e) {
            let model = $(this).attr('wire:model');
            if (model) {
                @this.set(model, $(this).val());
            }
        });
    });

    // Escuchar el evento para mostrar el modal de confirmación de eliminación
    Livewire.on('confirmDelete', (id) => {
        // Almacenar el ID para usarlo en el método deleteNotaEntrega
        @this.set('notaEntregaIdToDelete', id);
        $('#deleteConfirmationModal').modal('show');
    });

    // Escuchar eventos de notificación (ej. desde el componente Livewire)
    Livewire.on('show-add-register', () => {
        toastr.success('Nota de Entrega registrada exitosamente.');
    });

    Livewire.on('show-update-register', () => {
        toastr.info('Nota de Entrega actualizada exitosamente.');
    });

    Livewire.on('show-delete-register', () => {
        toastr.error('Nota de Entrega eliminada exitosamente.');
    });
</script>
@endpush