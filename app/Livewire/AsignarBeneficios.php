<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On; // Mantener si usas #[On] para otros métodos
use Livewire\Attributes\Validate; // Mantener si usas #[Validate] para propiedades o métodos
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; // Importar la fachada Auth

use App\Models\Persona;
use App\Models\Beneficio;
use App\Models\Entrega;
use App\Models\AsignacionBeneficioItem;
use App\Models\Historico;
use App\Models\StockMovement; // Importar el modelo StockMovement

class AsignarBeneficios extends Component
{
    public $search = '';
    public $results = null;
    public $showlist = false;
    public $id_persona;
    public $selected_tipo_beneficio = 'TODOS'; // Valor por defecto
    public $available_beneficios = [];
    public $selected_beneficio_id = null;
    public $cantidad_asignar = 1;
    public $assignedItems = [];

    // Reglas de validación generales para el componente
    protected array $rules = [
        'id_persona' => 'required|exists:personas,id',
        'assignedItems' => 'required|array|min:1',
        'assignedItems.*.beneficio_id' => 'required|exists:beneficios,id',
        'assignedItems.*.cantidad' => 'required|integer|min:1',
    ];

    // Mensajes de validación personalizados
    protected array $messages = [
        'id_persona.required' => 'Debe seleccionar una persona.',
        'id_persona.exists' => 'La persona seleccionada no es válida.',
        'assignedItems.required' => 'Debe añadir al menos un beneficio para asignar.',
        'assignedItems.min' => 'Debe añadir al menos un beneficio para asignar.',
        'assignedItems.*.beneficio_id.required' => 'El beneficio es obligatorio.',
        'assignedItems.*.beneficio_id.exists' => 'El beneficio seleccionado no es válido.',
        'assignedItems.*.cantidad.required' => 'La cantidad es obligatoria.',
        'assignedItems.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
        'assignedItems.*.cantidad.min' => 'La cantidad debe ser al menos 1.',
    ];

    public $tiposBeneficio = []; // Se poblará en mount()

    public function mount()
    {
        // Poblar los tipos de beneficio desde la base de datos
        $this->tiposBeneficio = Beneficio::select('tipo_beneficio')
                                        ->distinct()
                                        ->pluck('tipo_beneficio')
                                        ->toArray();
        // Añadir la opción 'TODOS' al principio
        array_unshift($this->tiposBeneficio, 'TODOS');
        $this->selected_tipo_beneficio = 'TODOS'; // Establecer un valor por defecto
        $this->loadAvailableBeneficios();
    }

    public function buscarRegistro()
    {
        // Validar solo el campo de búsqueda
        $this->validateOnly('search', [
            'search' => 'required|integer', // Regla específica para este método
        ], [
            'search.required' => 'La cédula es obligatoria.',
            'search.integer' => 'La cédula solo admite números.',
        ]);

        $persona = Persona::where('cedula', $this->search)->first();

        if ($persona) {
            $this->results = $persona;
            $this->id_persona = $persona->id;
            $this->showlist = true;
            $this->selected_tipo_beneficio = 'TODOS'; // Resetear filtro de tipo
            $this->selected_beneficio_id = null;
            $this->cantidad_asignar = 1;
            $this->assignedItems = []; // Limpiar ítems asignados para una nueva persona
            $this->loadAvailableBeneficios();
        } else {
            $this->dispatch('register-not-found', ['message' => 'Persona no encontrada con esa cédula.']);
            $this->resetearBusqueda();
        }
    }

    // Método para seleccionar una persona de la lista de resultados de búsqueda
    public function selectPerson($personId)
    {
        $this->id_persona = $personId;
        $persona = Persona::find($personId);
        $this->search = $persona->cedula . ' - ' . $persona->primer_nombre . ' ' . $persona->primer_apellido;
        $this->showlist = false; // Ocultar la lista de resultados
        $this->selected_tipo_beneficio = 'TODOS'; // Resetear tipo de beneficio
        $this->selected_beneficio_id = null;
        $this->cantidad_asignar = 1;
        $this->assignedItems = []; // Limpiar ítems asignados para una nueva persona
        $this->loadAvailableBeneficios(); // Recargar beneficios
    }


    public function updatedSelectedTipoBeneficio()
    {
        $this->loadAvailableBeneficios();
        $this->selected_beneficio_id = null;
        $this->cantidad_asignar = 1;
    }

    public function loadAvailableBeneficios()
    {
        $query = Beneficio::query();

        if ($this->selected_tipo_beneficio != 'TODOS') {
            $query->where('tipo_beneficio', $this->selected_tipo_beneficio);
        }

        // Solo mostrar beneficios con stock mayor a 0
        $this->available_beneficios = $query->where('stock', '>', 0)->get();
    }

    public function addBenefitItem()
    {
        $this->validate([
            'selected_beneficio_id' => 'required|exists:beneficios,id',
            'cantidad_asignar' => 'required|integer|min:1',
        ], [
            'selected_beneficio_id.required' => 'Debe seleccionar un beneficio.',
            'selected_beneficio_id.exists' => 'El beneficio seleccionado no es válido.',
            'cantidad_asignar.required' => 'La cantidad es obligatoria.',
            'cantidad_asignar.integer' => 'La cantidad debe ser un número entero.',
            'cantidad_asignar.min' => 'La cantidad debe ser al menos 1.',
        ]);

        $beneficio = Beneficio::find($this->selected_beneficio_id);

        if (!$beneficio) {
            $this->dispatch('stock-error', ['message' => 'Beneficio no encontrado.']);
            return;
        }

        $found = false;
        foreach ($this->assignedItems as $key => $item) {
            if ($item['beneficio_id'] == $beneficio->id) {
                // Verificar si al añadir más cantidad se excede el stock
                if (($item['cantidad'] + $this->cantidad_asignar) > $beneficio->stock) {
                    $this->dispatch('stock-error', ['message' => 'La cantidad total de ' . $beneficio->descripcion . ' excede el stock disponible. Stock actual: ' . $beneficio->stock]);
                    return;
                }
                $this->assignedItems[$key]['cantidad'] += $this->cantidad_asignar;
                $found = true;
                break;
            }
        }

        if (!$found) {
            // Verificar stock para la nueva adición de ítem
            if ($beneficio->stock < $this->cantidad_asignar) {
                $this->dispatch('stock-error', ['message' => 'No hay suficiente stock de ' . $beneficio->descripcion . '. Stock actual: ' . $beneficio->stock]);
                return;
            }
            $this->assignedItems[] = [
                'beneficio_id' => $beneficio->id,
                'descripcion' => $beneficio->descripcion,
                'tipo_beneficio' => $beneficio->tipo_beneficio,
                'cantidad' => $this->cantidad_asignar,
            ];
        }

        // Limpiar campos para la siguiente adición
        $this->selected_beneficio_id = null;
        $this->cantidad_asignar = 1;
        $this->dispatch('item-added'); // Opcional: para confirmación visual
    }

    public function removeBenefitItem($index)
    {
        if (isset($this->assignedItems[$index])) {
            unset($this->assignedItems[$index]);
            $this->assignedItems = array_values($this->assignedItems); // Re-indexar el array
            $this->dispatch('item-removed');
        }
    }

    public function saveAssignment()
    {
        $this->validate(); // Validar las reglas generales del componente

        if (empty($this->assignedItems)) {
            $this->dispatch('stock-error', ['message' => 'Debe añadir al menos un beneficio para asignar.']);
            return;
        }

        try {
            DB::transaction(function () {
                // 1. Crear la Entrega
                $entrega = Entrega::create([
                    'persona_id' => $this->id_persona,
                    'fecha_entrega' => Carbon::now(),
                ]);

                foreach ($this->assignedItems as $item) {
                    $beneficio = Beneficio::find($item['beneficio_id']);

                    // Re-verificar stock dentro de la transacción (doble verificación por concurrencia)
                    if (!$beneficio || $beneficio->stock < $item['cantidad']) {
                        // Si el stock es insuficiente, lanza una excepción para hacer rollback
                        throw new \Exception('Stock insuficiente para ' . $item['descripcion'] . '. Stock disponible: ' . ($beneficio->stock ?? 0));
                    }

                    // 2. Crear el AsignacionBeneficioItem
                    AsignacionBeneficioItem::create([
                        'entrega_id' => $entrega->id,
                        'beneficio_id' => $item['beneficio_id'],
                        'cantidad' => $item['cantidad'],
                    ]);

                    // 3. Actualizar el stock del Beneficio
                    $beneficio->decrement('stock', $item['cantidad']);

                    // 4. Registrar en Historico
                    Historico::create([
                        'persona_id' => $this->id_persona,
                        'beneficio_id' => $item['beneficio_id'],
                        'fecha_entrega' => $entrega->fecha_entrega,
                    ]);

                    // 5. Registrar StockMovement (SALIDA por ASIGNACION)
                    StockMovement::create([
                        'beneficio_id' => $item['beneficio_id'],
                        'cantidad_movida' => -$item['cantidad'], // Cantidad negativa para salida
                        'tipo_movimiento' => 'ASIGNACION',
                        'observaciones' => 'Asignación a persona con C.I. ' . Persona::find($this->id_persona)->cedula,
                        'user_id' => Auth::id(), // ID del usuario autenticado
                        'created_at' => $entrega->fecha_entrega, // Usar la misma fecha de la entrega
                        'updated_at' => $entrega->fecha_entrega,
                    ]);
                }

                // Disparar evento para abrir el PDF del acta (solo si la transacción es exitosa)
                $this->dispatch('open-acta-pdf', ['entregaId' => $entrega->id]);

            }); // Fin de la transacción

            // Si la transacción fue exitosa, despachar mensaje de éxito y resetear
            $this->dispatch('assignment-saved', ['message' => 'Beneficios asignados y stock actualizado correctamente.']);
            $this->resetearBusqueda(); // Resetear campos después del éxito

        } catch (\Exception $e) {
            // Si ocurre una excepción (ej. stock insuficiente), despachar el error
            $this->dispatch('stock-error', ['message' => 'Error al guardar la asignación: ' . $e->getMessage()]);
        }
    }

    public function resetearBusqueda()
    {
        $this->reset([
            'search',
            'results',
            'showlist',
            'id_persona',
            'selected_tipo_beneficio',
            'available_beneficios',
            'selected_beneficio_id',
            'cantidad_asignar',
            'assignedItems',
        ]);
        $this->resetValidation();
        $this->loadAvailableBeneficios(); // Recargar beneficios después de resetear
    }

    public function render()
    {
        return view('livewire.asignar-beneficios', [
            'persona' => $this->id_persona ? Persona::find($this->id_persona) : null,
            // 'tiposBeneficio' ya es una propiedad pública, no es necesario pasarla aquí
        ]);
    }
}