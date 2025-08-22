<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Beneficio;
use App\Models\StockMovement; // Importa el nuevo modelo
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; // Para obtener el ID del usuario autenticado

class GestionarInventarioBeneficios extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    // Propiedades para la gestión de stock
    public $selectedBeneficioId;
    public $selectedBeneficioNombre;

    #[Validate('required|integer|min:1', message: 'La cantidad debe ser un número entero positivo.')]
    public $cantidad = 1;

    // Propiedad para las observaciones al restar stock
    public $observaciones = '';


    /**
     * Abre el modal para añadir stock.
     * @param int $beneficioId El ID del beneficio.
     * @param string $beneficioNombre El nombre del beneficio.
     */
    #[On('open-add-stock-modal')]
    public function openAddStockModal($beneficioId, $beneficioNombre)
    {
        $this->resetValidation(); // Limpia cualquier error de validación anterior
        $this->selectedBeneficioId = $beneficioId;
        $this->selectedBeneficioNombre = $beneficioNombre;
        $this->cantidad = 1; // Resetea la cantidad a 1 por defecto
        $this->dispatch('show-add-stock-modal'); // Dispara evento JS para abrir el modal
    }

    /**
     * Abre el modal para restar stock.
     * @param int $beneficioId El ID del beneficio.
     * @param string $beneficioNombre El nombre del beneficio.
     */
    #[On('open-subtract-stock-modal')]
    public function openSubtractStockModal($beneficioId, $beneficioNombre)
    {
        $this->resetValidation(); // Limpia cualquier error de validación anterior
        $this->selectedBeneficioId = $beneficioId;
        $this->selectedBeneficioNombre = $beneficioNombre;
        $this->cantidad = 1; // Resetea la cantidad a 1 por defecto
        $this->observaciones = ''; // Resetea las observaciones al abrir el modal de resta
        $this->dispatch('show-subtract-stock-modal'); // Dispara evento JS para abrir el modal
    }

    /**
     * Cierra el modal de añadir stock y resetea las propiedades.
     */
    public function closeAddStockModal()
    {
        $this->dispatch('hide-add-stock-modal'); // Dispara evento JS para cerrar el modal
        $this->reset(['selectedBeneficioId', 'selectedBeneficioNombre', 'cantidad']);
    }

    /**
     * Cierra el modal de restar stock y resetea las propiedades.
     */
    public function closeSubtractStockModal()
    {
        $this->dispatch('hide-subtract-stock-modal'); // Dispara evento JS para cerrar el modal
        $this->reset(['selectedBeneficioId', 'selectedBeneficioNombre', 'cantidad', 'observaciones']); // Resetea observaciones
    }

    /**
     * Añade la cantidad especificada al stock del beneficio seleccionado.
     */
    public function addStock()
    {
        // Valida solo el campo 'cantidad' para esta acción
        $this->validateOnly('cantidad');

        DB::transaction(function () {
            $beneficio = Beneficio::find($this->selectedBeneficioId);

            // Verifica si el beneficio existe
            if (!$beneficio) {
                $this->dispatch('stock-error', message: 'Beneficio no encontrado.');
                return;
            }

            // Incrementa el stock del beneficio
            $beneficio->increment('stock', $this->cantidad);

            // Crea un registro de movimiento de stock
            StockMovement::create([
                'beneficio_id' => $beneficio->id,
                'cantidad_movida' => $this->cantidad,
                'tipo_movimiento' => 'ENTRADA_MANUAL',
                'observaciones' => 'Añadido manualmente desde la gestión de inventario.',
                'user_id' => Auth::id(), // Guarda el ID del usuario autenticado
            ]);

            $this->dispatch('stock-updated', message: "Se han añadido {$this->cantidad} unidades a {$beneficio->descripcion}.");
        });

        $this->closeAddStockModal(); // Cierra el modal después de la operación
        $this->dispatch('refreshComponent'); // Dispara evento para refrescar la tabla en la vista
    }

    /**
     * Resta la cantidad especificada del stock del beneficio seleccionado.
     */
    public function subtractStock()
    {
        // Valida tanto la cantidad como las observaciones para esta acción
        $this->validate([
            'cantidad' => 'required|integer|min:1',
            'observaciones' => 'required|string|min:5',
        ], [
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',
            'observaciones.required' => 'Las observaciones son obligatorias.',
            'observaciones.string' => 'Las observaciones deben ser texto.',
            'observaciones.min' => 'Las observaciones deben tener al menos 5 caracteres.',
        ]);

        DB::transaction(function () {
            $beneficio = Beneficio::find($this->selectedBeneficioId);

            // Verifica si el beneficio existe
            if (!$beneficio) {
                $this->dispatch('stock-error', message: 'Beneficio no encontrado.');
                return;
            }

            // Verifica si hay suficiente stock para restar
            if ($beneficio->stock < $this->cantidad) {
                $this->dispatch('stock-error', message: 'No se puede restar esa cantidad. Stock actual: ' . $beneficio->stock);
                return;
            }

            // Decrementa el stock del beneficio
            $beneficio->decrement('stock', $this->cantidad);

            // Crea un registro de movimiento de stock
            StockMovement::create([
                'beneficio_id' => $beneficio->id,
                'cantidad_movida' => -$this->cantidad, // Cantidad negativa para indicar resta
                'tipo_movimiento' => 'SALIDA_MANUAL',
                'observaciones' => $this->observaciones,
                'user_id' => Auth::id(), // Guarda el ID del usuario autenticado
            ]);

            // Incluye las observaciones en el mensaje de éxito
            $this->dispatch('stock-updated', message: "Se han restado {$this->cantidad} unidades a {$beneficio->descripcion}. Observaciones: {$this->observaciones}");
        });

        $this->closeSubtractStockModal(); // Cierra el modal después de la operación
        $this->dispatch('refreshComponent'); // Dispara evento para refrescar la tabla en la vista
    }

    /**
     * Reinicia la paginación cuando se realiza una búsqueda.
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Renderiza la vista del componente.
     * @return \Illuminate\Contracts\View\View
     */
    #[On('refreshComponent')] // Escucha este evento para refrescar la tabla
    public function render()
    {
        $beneficios = Beneficio::query()
            ->when($this->search, function ($query) {
                $query->where('descripcion', 'like', '%' . $this->search . '%')
                      ->orWhere('tipo_beneficio', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate($this->perPage);

        return view('livewire.gestionar-inventario-beneficios', [
            'beneficios' => $beneficios,
        ]);
    }
}