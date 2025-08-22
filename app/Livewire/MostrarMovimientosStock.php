<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\StockMovement; // Importa el modelo de movimiento de stock
use App\Models\Beneficio;     // Importa el modelo de beneficio para el filtro
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route; // Importa la fachada Route

class MostrarMovimientosStock extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $fechaInicio = '';
    public $fechaFin = '';
    public $selectedBeneficio = ''; // Para filtrar por beneficio
    public $tiposMovimiento = [
        'TODOS',
        'ENTRADA_MANUAL',
        'SALIDA_MANUAL',
        'ASIGNACION' // Si también registras asignaciones desde AsignarBeneficios
    ];
    public $selectedTipoMovimiento = 'TODOS';

    public function mount()
    {
        // Inicializa las fechas con el mes actual por defecto
        $this->fechaFin = Carbon::now()->format('Y-m-d');
        $this->fechaInicio = Carbon::now()->startOfMonth()->format('Y-m-d');
    }

    // Reinicia la paginación cuando se cambia la búsqueda o los filtros
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFechaInicio()
    {
        $this->resetPage();
    }

    public function updatingFechaFin()
    {
        $this->resetPage();
    }

    public function updatingSelectedBeneficio()
    {
        $this->resetPage();
    }

    public function updatingSelectedTipoMovimiento()
    {
        $this->resetPage();
    }

    /**
     * Genera la URL para el reporte PDF con los filtros actuales y la abre en una nueva pestaña.
     */
    public function generarPdf()
    {
        // Construye los parámetros de la URL con los valores actuales de los filtros
        $queryParams = http_build_query([
            'search' => $this->search,
            'fechaInicio' => $this->fechaInicio,
            'fechaFin' => $this->fechaFin,
            'selectedBeneficio' => $this->selectedBeneficio,
            'selectedTipoMovimiento' => $this->selectedTipoMovimiento,
        ]);

        // Genera la URL completa usando la ruta nombrada
        $url = route('reporte.movimientos_stock_pdf') . '?' . $queryParams;

        // Dispara un evento JavaScript para que el navegador abra la URL en una nueva pestaña
        $this->dispatch('open-stock-movement-pdf', url: $url);
    }


    public function render()
    {
        $movimientos = StockMovement::query()
            ->with(['beneficio', 'user']) // Carga las relaciones para mostrar descripción y usuario
            ->when($this->search, function ($query) {
                $query->where('observaciones', 'like', '%' . $this->search . '%')
                      ->orWhere('tipo_movimiento', 'like', '%' . $this->search . '%')
                      ->orWhereHas('beneficio', function ($q) {
                          $q->where('descripcion', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->fechaInicio, function ($query) {
                $query->whereDate('created_at', '>=', $this->fechaInicio);
            })
            ->when($this->fechaFin, function ($query) {
                $query->whereDate('created_at', '<=', $this->fechaFin);
            })
            ->when($this->selectedBeneficio, function ($query) {
                $query->where('beneficio_id', $this->selectedBeneficio);
            })
            ->when($this->selectedTipoMovimiento != 'TODOS', function ($query) {
                $query->where('tipo_movimiento', $this->selectedTipoMovimiento);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $beneficiosDisponibles = Beneficio::orderBy('descripcion')->get();

        return view('livewire.mostrar-movimientos-stock', [
            'movimientos' => $movimientos,
            'beneficiosDisponibles' => $beneficiosDisponibles,
        ]);
    }
}