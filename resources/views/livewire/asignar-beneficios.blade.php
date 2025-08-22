<div>
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Asignar Beneficios</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label for="search">Buscar Persona por Cédula o Nombre:</label>
                <input type="text" class="form-control" id="search" wire:model.live.debounce.300ms="search" placeholder="Ej: 12345678 o Juan Perez">
                @error('search') <span class="text-danger">{{ $message }}</span> @enderror
                <button class="btn btn-info mt-2" wire:click="buscarRegistro">Buscar</button>
            </div>

            @if($showlist && !empty($results))
                <ul class="list-group mt-2">
                    {{-- Si results es un solo modelo, mostrarlo. Si es una colección, iterar. --}}
                    @if($results instanceof \App\Models\Persona)
                        <li class="list-group-item list-group-item-action" wire:click="selectPerson({{ $results->id }})">
                            {{ $results->cedula }} - {{ $results->primer_nombre }} {{ $results->primer_apellido }}
                        </li>
                    @else
                        @foreach($results as $person)
                            <li class="list-group-item list-group-item-action" wire:click="selectPerson({{ $person->id }})">
                                {{ $person->cedula }} - {{ $person->primer_nombre }} {{ $person->primer_apellido }}
                            </li>
                        @endforeach
                    @endif
                </ul>
            @endif

            @if($id_persona)
                <div class="card card-secondary mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Persona Seleccionada:</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Cédula:</strong> {{ $persona->cedula }}</p>
                        <p><strong>Nombre Completo:</strong> {{ $persona->primer_nombre }} {{ $persona->segundo_nombre }} {{ $persona->primer_apellido }} {{ $persona->segundo_apellido }}</p>
                        <p><strong>Dirección:</strong> {{ $persona->direccion }}</p>
                        <p><strong>Teléfono:</strong> {{ $persona->telefono }}</p>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label for="selected_tipo_beneficio">Filtrar Beneficios por Tipo:</label>
                    <select class="form-control" wire:model.live="selected_tipo_beneficio">
                        @foreach($tiposBeneficio as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="selected_beneficio_id">Seleccionar Beneficio:</label>
                    <select class="form-control" wire:model.live="selected_beneficio_id">
                        <option value="">-- Seleccione un Beneficio --</option>
                        @foreach($available_beneficios as $beneficio)
                            <option value="{{ $beneficio->id }}">{{ $beneficio->descripcion }} (Stock: {{ $beneficio->stock }})</option>
                        @endforeach
                    </select>
                    @error('selected_beneficio_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="cantidad_asignar">Cantidad a Asignar:</label>
                    <input type="number" class="form-control" wire:model.live="cantidad_asignar" min="1">
                    @error('cantidad_asignar') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <button class="btn btn-primary mt-2" wire:click="addBenefitItem">
                    <i class="fas fa-plus"></i> Añadir Beneficio a la Lista
                </button>

                <hr class="my-4">

                <h4>Beneficios a Asignar:</h4>
                @error('assignedItems') <span class="text-danger">{{ $message }}</span> @enderror
                @if(empty($assignedItems))
                    <p class="text-muted">No hay beneficios añadidos para esta asignación.</p>
                @else
                    <ul class="list-group">
                        @foreach($assignedItems as $index => $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['descripcion'] }} ({{ $item['cantidad'] }})
                                <button class="btn btn-danger btn-sm" wire:click="removeBenefitItem({{ $index }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <button class="btn btn-success mt-4" wire:click="saveAssignment">
                    <i class="fas fa-save"></i> Guardar Asignación
                </button>
            @endif
        </div>
    </div>
</div>

@push('js')
<script>
    // Escuchar eventos de Livewire para mostrar notificaciones
    Livewire.on('stock-error', (event) => {
        toastr.error(event.message, '¡Error!'); // Cambiado a '¡Error!' para ser más genérico
    });

    Livewire.on('assignment-saved', (event) => {
        toastr.success(event.message, '¡Éxito!');
        // Opcional: Recargar la página o redirigir después de un éxito
        // setTimeout(() => { window.location.href = '/historico/index'; }, 2000);
    });

    Livewire.on('item-added', () => {
        toastr.info('Beneficio añadido a la lista.');
    });

    Livewire.on('item-removed', () => {
        toastr.warning('Beneficio eliminado de la lista.');
    });

    Livewire.on('register-not-found', (event) => {
        toastr.error(event.message, 'Búsqueda');
    });

    Livewire.on('open-acta-pdf', (event) => {
        const url = `/acta/pdf/${event.entregaId}`; // Asumiendo que la ruta es /acta/pdf/{id}
        window.open(url, '_blank');
    });

</script>
@endpush