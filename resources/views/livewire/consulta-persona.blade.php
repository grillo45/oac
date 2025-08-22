<div>
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Consulta de Entregas por Persona</h3>
        </div>
        <div class="card-body">
            {{-- Sección de Búsqueda de Persona --}}
            <div class="form-group">
                <label for="search">Buscar Persona por Cédula o Nombre:</label>
                <input type="text" class="form-control" id="search" wire:model.live.debounce.300ms="search" placeholder="Ej: 12345678 o Juan Perez">
                @error('search') <span class="text-danger">{{ $message }}</span> @enderror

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
            </div>

            {{-- Detalles de la Persona Seleccionada --}}
            @if($personaSeleccionada)
                <div class="card card-secondary mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Persona Seleccionada:</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Cédula:</strong> {{ $personaSeleccionada->cedula }}</p>
                        <p><strong>Nombre Completo:</strong> {{ $personaSeleccionada->primer_nombre }} {{ $personaSeleccionada->segundo_nombre }} {{ $personaSeleccionada->primer_apellido }} {{ $personaSeleccionada->segundo_apellido }}</p>
                        <p><strong>Dirección:</strong> {{ $personaSeleccionada->direccion }}</p>
                        <p><strong>Teléfono:</strong> {{ $personaSeleccionada->telefono }}</p>
                    </div>
                </div>

                {{-- Filtros de Fecha --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fechaInicio">Fecha Inicio:</label>
                        <input type="date" class="form-control" wire:model.live="fechaInicio" id="fechaInicio">
                        @error('fechaInicio') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="fechaFin">Fecha Fin:</label>
                        <input type="date" class="form-control" wire:model.live="fechaFin" id="fechaFin">
                        @error('fechaFin') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Controles de Paginación y Botones de Acción --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="perPage">Entregas por página:</label>
                        <select class="form-control" wire:model.live="perPage" id="perPage">
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <div class="col-md-8 text-right d-flex align-items-end justify-content-end">
                        <button class="btn btn-secondary mt-auto mr-2" wire:click="clearFilters">
                            <i class="fas fa-eraser"></i> Limpiar Filtros
                        </button>
                        <button class="btn btn-danger mt-auto" wire:click="generarPdf" wire:loading.attr="disabled" wire:target="generarPdf">
                            <i class="fas fa-file-pdf"></i> Reporte
                            <span wire:loading wire:target="generarPdf" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>

                {{-- Tabla de Entregas --}}
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>ID Entrega</th>
                                <th>Fecha Entrega</th>
                                <th>Beneficio</th>
                                <th>Cantidad</th>
                                {{-- Puedes añadir más columnas si Historico o Entregas tienen más datos relevantes --}}
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entregas as $entrega)
                                @foreach($entrega->items as $item)
                                    <tr>
                                        <td>{{ $entrega->id }}</td>
                                        <td>{{ $entrega->fecha_entrega->format('d-m-Y') }}</td>
                                        <td>{{ $item->beneficio->descripcion ?? 'N/A' }}</td>
                                        <td>{{ $item->cantidad }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No se encontraron entregas para esta persona con los filtros aplicados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Enlaces de Paginación --}}
                <div class="mt-3">
                    {{ $entregas->links() }}
                </div>
            @else
                <div class="alert alert-info mt-3" role="alert">
                    Por favor, busque y seleccione una persona para ver sus entregas.
                </div>
            @endif
        </div>
    </div>
</div>

@push('js')
<script>
    let pdfWindowOpened = false; // Bandera para evitar múltiples aperturas de ventana del PDF

    Livewire.on('no-person-selected', (event) => {
        toastr.info(event.message, 'Información');
    });

    Livewire.on('no-deliveries-found', (event) => {
        toastr.warning(event.message, 'Sin Resultados');
    });

    Livewire.on('error-validation', (event) => {
        toastr.error(event.message, 'Error de Validación');
    });

    Livewire.on('register-not-found', (event) => {
        toastr.error(event.message, 'Búsqueda');
    });

    Livewire.on('error-generation', (event) => {
        toastr.error(event.message, 'Error al Generar Reporte');
    });

    // Listener para abrir el PDF cuando el evento 'open-entregas-persona-pdf' es disparado
    Livewire.on('open-entregas-persona-pdf', (event) => {
        if (pdfWindowOpened) {
            console.log('Ventana PDF ya abierta recientemente, ignorando segundo despacho.');
            return; // Evita abrir una segunda ventana
        }

        const url = event.url;
        window.open(url, '_blank');
        pdfWindowOpened = true; // Establece la bandera a true

        // Reinicia la bandera después de un corto retraso (ej. 2 segundos)
        setTimeout(() => {
            pdfWindowOpened = false;
            console.log('Bandera de ventana PDF reiniciada.');
        }, 2000); // Ajusta el retraso según sea necesario
    });
</script>
@endpush