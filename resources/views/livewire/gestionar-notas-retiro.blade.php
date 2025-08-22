<div>
    <!-- Sección de Búsqueda y Filtro -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Buscar Notas de Retiro Existentes</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-8 offset-sm-2">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" wire:model.live.debounce.300ms="search" placeholder="Buscar por persona, beneficio o contenido...">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Formulario para Crear/Editar Nota de Retiro -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ $modoEdicion ? 'Editar Nota de Retiro' : 'Registrar Nueva Nota de Retiro' }}</h3>
        </div>
        <form wire:submit="saveNotaRetiro" class="form-horizontal">
            <div class="card-body">
                <div class="row">
                    <!-- Fecha de Emisión (Automática y No Editable) -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Fecha de Emisión</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                </div>
                                <!-- Muestra la fecha actual como texto, no como input editable -->
                                <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($fecha_emision)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- Selector de Persona -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="persona_id">Persona que Retira</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model="persona_id" id="persona_select">
                                    <option value="">Seleccione una Persona</option>
                                    @foreach ($personas as $persona)
                                        <option value="{{ $persona->id }}">{{ $persona->primer_nombre }} {{ $persona->primer_apellido }} (C.I. {{ $persona->cedula }})</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('persona_id') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Selector de Beneficio -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="beneficio_id">Beneficio a Retirar</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-gift"></i></span>
                                </div>
                                <select class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" wire:model="beneficio_id" id="beneficio_select">
                                    <option value="">Seleccione un Beneficio</option>
                                    @foreach ($beneficios as $beneficio)
                                        <option value="{{ $beneficio->id }}">{{ $beneficio->descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('beneficio_id') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- Cantidad a Retirar -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="cantidad_entregada">Cantidad a Retirar</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                                </div>
                                <input type="number" class="form-control" id="cantidad_entregada" wire:model.blur="cantidad_entregada" min="1">
                            </div>
                            @error('cantidad_entregada') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Firmante (Quien procesa/entrega la nota) -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="firmante">Nombre de quien Procesa/Entrega</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                </div>
                                <input type="text" class="form-control" id="firmante" wire:model="firmante" onkeyup="this.value = this.value.toUpperCase();">
                            </div>
                            @error('firmante') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- Observaciones Adicionales (Contenido) -->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="observaciones_adicionales">Observaciones Adicionales (Opcional)</label>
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

                {{-- La dependencia_id se ha eliminado del formulario principal ya que no se usa directamente en el PDF según la nueva estructura --}}
                {{-- Si Dependencia es crucial para tu modelo NotaRetiro, deberías reevaluar su necesidad o cómo se relaciona con el PDF --}}
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save"></i> {{ $modoEdicion ? 'Actualizar Nota' : 'Crear Nota de Retiro' }}
                </button>
                @if($modoEdicion)
                    <button type="button" class="btn btn-default float-right" wire:click="resetForm">
                        <i class="fas fa-times"></i> Cancelar Edición
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabla de Notas de Retiro Existentes -->
    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title">Listado de Notas de Retiro</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha Emisión</th>
                        <th>Persona</th>
                        <th>Beneficio</th>
                        <th>Cantidad</th>
                        <th>Firmante</th>
                        <th>Contenido</th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notasRetiro as $nota)
                        <tr wire:key="nota-retiro-{{ $nota->id }}">
                            <td>{{ $nota->id }}</td>
                            <td>{{ $nota->fecha_emision->format('d/m/Y') }}</td>
                            <td>{{ $nota->persona->primer_nombre }} {{ $nota->persona->primer_apellido }} (C.I. {{ $nota->persona->cedula }})</td>
                            <td>{{ $nota->beneficio->descripcion }}</td>
                            <td>{{ $nota->cantidad_entregada }}</td>
                            <td>{{ $nota->firmante }}</td>
                            <td>{{ Str::limit($nota->contenido, 50) }}</td>
                            <td>
                                <button type="button" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Editar Nota" wire:click="editNotaRetiro({{ $nota->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Eliminar Nota" wire:click="$dispatch('confirmDelete', { id: {{ $nota->id }} })">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <a href="{{ route('documentos.nota_retiro_pdf', $nota->id) }}" target="_blank" class="btn btn-xs btn-default text-info mx-1 shadow" title="Generar PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No hay notas de retiro registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer clearfix">
            {{ $notasRetiro->links() }}
        </div>
    </div>

    <!-- Modal de Gestión de Dependencias (si está en este componente) -->
    <div class="modal fade" id="dependenciaModal" tabindex="-1" role="dialog" aria-labelledby="dependenciaModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="dependenciaModalLabel">{{ $currentDependenciaId ? 'Editar Dependencia' : 'Agregar Nueva Dependencia' }}</h5>
                    <button type="button" class="close text-white" wire:click="closeDependenciaModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="saveDependencia">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="dependenciaNombre">Nombre de la Dependencia</label>
                            <input type="text" class="form-control" id="dependenciaNombre" wire:model.live="dependenciaNombre" onkeyup="this.value = this.value.toUpperCase();">
                            @error('dependenciaNombre') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="dependenciaDescripcion">Descripción (Opcional)</label>
                            <textarea class="form-control" id="dependenciaDescripcion" wire:model="dependenciaDescripcion" rows="3"></textarea>
                            @error('dependenciaDescripcion') <span class="error text-danger">{{ $message }}</span> @enderror
                        </div>

                        <hr class="my-4">
                        <h5>Dependencias Existentes</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th style="width: 100px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dependencias as $dep)
                                        <tr>
                                            <td>{{ $dep->id }}</td>
                                            <td>{{ $dep->nombre }}</td>
                                            <td>{{ Str::limit($dep->descripcion, 50) }}</td>
                                            <td>
                                                <button type="button" wire:click="openDependenciaModal({{ $dep->id }})" class="btn btn-sm btn-primary" title="Editar Dependencia">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" wire:click="$dispatch('confirmDeleteDependencia', { id: {{ $dep->id }} })" class="btn btn-sm btn-danger" title="Eliminar Dependencia">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No hay dependencias registradas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeDependenciaModal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> {{ $currentDependenciaId ? 'Actualizar Dependencia' : 'Guardar Dependencia' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación de Nota de Retiro -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirmar Eliminación de Nota</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Está seguro de que desea eliminar esta Nota de Retiro? Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" wire:click="deleteNotaRetiro" data-dismiss="modal">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación de Dependencia -->
    <div class="modal fade" id="deleteDependenciaConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteDependenciaConfirmationModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteDependenciaConfirmationModalLabel">Confirmar Eliminación de Dependencia</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Está seguro de que desea eliminar esta Dependencia? Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" wire:click="deleteDependencia({{ $this->dependenciaIdToDelete }})" data-dismiss="modal">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ¡IMPORTANTE! ELIMINAR EL BLOQUE <script> DE AQUÍ. DEBE ESTAR EN LA PLANTILLA PRINCIPAL. --}}
</div>