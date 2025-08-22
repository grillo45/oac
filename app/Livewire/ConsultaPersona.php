<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Models\Entrega;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route; // Importar la fachada Route

class ConsultaPersona extends Component
{
    use WithPagination;

    // Propiedades para la búsqueda y selección de persona
    public $search = '';
    public $results = [];
    public $showlist = false;
    public $id_persona = null; // ID de la persona seleccionada

    // Propiedades para los filtros de fecha
    public $fechaInicio = '';
    public $fechaFin = '';

    // Propiedad para la paginación
    public $perPage = 10;

    // Propiedad para almacenar la persona seleccionada (objeto)
    public $personaSeleccionada = null;

    // Reglas de validación (opcional, si quieres validar la búsqueda)
    protected $rules = [
        'search' => 'nullable|string|min:2', // La búsqueda puede ser por nombre o cédula
        'fechaInicio' => 'nullable|date',
        'fechaFin' => 'nullable|date|after_or_equal:fechaInicio',
    ];

    protected $messages = [
        'search.min' => 'Ingrese al menos 2 caracteres para buscar una persona.',
        'fechaFin.after_or_equal' => 'La fecha fin no puede ser anterior a la fecha inicio.',
    ];

    public function mount()
    {
        // Inicializar fechas con el mes actual por defecto
        $this->fechaFin = Carbon::now()->format('Y-m-d');
        $this->fechaInicio = Carbon::now()->startOfMonth()->format('Y-m-d');
    }

    // Se ejecuta cada vez que 'search' cambia
    public function updatedSearch()
    {
        $this->resetPage(); // Resetear paginación al cambiar la búsqueda
        if (strlen($this->search) >= 2) {
            $this->results = Persona::where('cedula', 'like', '%' . $this->search . '%')
                                    ->orWhere('primer_nombre', 'like', '%' . $this->search . '%')
                                    ->orWhere('primer_apellido', 'like', '%' . $this->search . '%')
                                    ->get();
            $this->showlist = true;
        } else {
            $this->results = [];
            $this->showlist = false;
            $this->id_persona = null;
            $this->personaSeleccionada = null;
        }
    }

    // Se ejecuta cada vez que 'fechaInicio' o 'fechaFin' cambian
    public function updatedFechaInicio()
    {
        $this->resetPage();
        $this->validateOnly('fechaInicio');
    }

    public function updatedFechaFin()
    {
        $this->resetPage();
        $this->validateOnly('fechaFin');
    }

    // Se ejecuta cada vez que 'perPage' cambia
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    // Método para seleccionar una persona de los resultados de búsqueda
    public function selectPerson($personId)
    {
        $this->id_persona = $personId;
        $this->personaSeleccionada = Persona::find($personId);
        $this->search = $this->personaSeleccionada->cedula . ' - ' . $this->personaSeleccionada->primer_nombre . ' ' . $this->personaSeleccionada->primer_apellido;
        $this->showlist = false; // Ocultar la lista de resultados
        $this->resetPage(); // Resetear paginación al seleccionar nueva persona
    }

    // Método para limpiar todos los filtros y la selección de persona
    public function clearFilters()
    {
        $this->reset([
            'search',
            'results',
            'showlist',
            'id_persona',
            'fechaInicio',
            'fechaFin',
            'personaSeleccionada',
        ]);
        // Re-inicializar fechas por defecto si es necesario
        $this->fechaFin = Carbon::now()->format('Y-m-d');
        $this->fechaInicio = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->resetPage();
    }

    /**
     * Genera la URL para el reporte PDF con los filtros actuales y la abre en una nueva pestaña.
     */
    public function generarPdf()
    {
        if (!$this->id_persona) {
            $this->dispatch('error-generation', ['message' => 'Debe seleccionar una persona para generar el reporte.']);
            return;
        }

        // Construye los parámetros de la URL con los valores actuales de los filtros
        $queryParams = http_build_query([
            'id_persona' => $this->id_persona,
            'fechaInicio' => $this->fechaInicio,
            'fechaFin' => $this->fechaFin,
        ]);

        // Genera la URL completa usando la ruta nombrada
        $url = route('reporte.entregas_persona_pdf') . '?' . $queryParams;

        // Dispara un evento JavaScript para que el navegador abra la URL en una nueva pestaña
        $this->dispatch('open-entregas-persona-pdf', url: $url);
    }

    public function render()
    {
        $entregas = collect(); // Colección vacía por defecto

        if ($this->id_persona) {
            // Validar las fechas antes de la consulta
            $this->validate([
                'fechaInicio' => 'nullable|date',
                'fechaFin' => 'nullable|date|after_or_equal:fechaInicio',
            ]);

            $query = Entrega::where('persona_id', $this->id_persona)
                            ->with(['items.beneficio', 'persona']); // Cargar ítems y beneficios relacionados

            if ($this->fechaInicio) {
                $query->whereDate('fecha_entrega', '>=', $this->fechaInicio);
            }

            if ($this->fechaFin) {
                $query->whereDate('fecha_entrega', '<=', $this->fechaFin);
            }

            $entregas = $query->orderBy('fecha_entrega', 'desc')->paginate($this->perPage);

            if ($entregas->isEmpty() && ($this->fechaInicio || $this->fechaFin)) {
                $this->dispatch('no-deliveries-found', ['message' => 'No se encontraron entregas para la persona en el rango de fechas seleccionado.']);
            } elseif ($entregas->isEmpty() && !$this->fechaInicio && !$this->fechaFin) {
                 $this->dispatch('no-deliveries-found', ['message' => 'No se encontraron entregas para la persona seleccionada.']);
            }
        } else {
            // No despachar este mensaje en cada render si no hay persona seleccionada,
            // ya que el @else en la vista ya maneja el estado inicial.
            // $this->dispatch('no-person-selected', ['message' => 'Seleccione una persona para ver sus entregas.']);
        }


        return view('livewire.consulta-persona', [
            'entregas' => $entregas,
        ]);
    }
}