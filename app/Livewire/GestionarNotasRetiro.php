<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Validate; // Mantener para las validaciones no condicionales
use Livewire\Attributes\On;
use Carbon\Carbon;
use App\Models\NotaRetiro;
use App\Models\Dependencia;
use App\Models\Beneficio;
use App\Models\Persona;

class GestionarNotasRetiro extends Component
{
    use WithPagination;

    // Propiedades para la búsqueda y filtro
    public $search = '';
    public $perPage = 10;

    // Propiedades del formulario de Nota de Retiro
    public $notaRetiroId;
    public $modoEdicion = false;

    // Campos del formulario
    #[Validate('required|date', message: 'La fecha de emisión es obligatoria.')]
    public $fecha_emision;

    #[Validate('required|exists:personas,id', message: 'Debe seleccionar una persona.')]
    public $persona_id;

    #[Validate('required|exists:beneficios,id', message: 'Debe seleccionar un beneficio.')]
    public $beneficio_id;

    #[Validate('required|integer|min:1', message: 'La cantidad a retirar debe ser un número entero positivo.')]
    public $cantidad_entregada;

    #[Validate('required|string|max:255', message: 'El nombre del firmante es obligatorio.')]
    public $firmante;

    #[Validate('nullable|string|max:1000', message: 'Las observaciones no pueden exceder los 1000 caracteres.')]
    public $observaciones_adicionales;

    // Propiedades para la gestión de dependencias
    public $currentDependenciaId;
    public $dependenciaNombre; // Ya no tiene #[Validate] con 'on'
    public $dependenciaDescripcion; // Ya no tiene #[Validate]

    // Propiedades para SweetAlert2
    public $notaRetiroIdToDelete;
    public $dependenciaIdToDelete;

    public function mount()
    {
        $this->fecha_emision = Carbon::now()->format('Y-m-d');
    }

    // Definición de reglas de validación. Aquí manejaremos las reglas condicionales.
    protected function rules()
    {
        return [
            'fecha_emision' => 'required|date',
            'persona_id' => 'required|exists:personas,id',
            'beneficio_id' => 'required|exists:beneficios,id',
            'cantidad_entregada' => 'required|integer|min:1',
            'firmante' => 'required|string|max:255',
            'observaciones_adicionales' => 'nullable|string|max:1000',
            'dependenciaNombre' => [
                'required',
                'string',
                'max:255',
                // Regla de unicidad condicional
                $this->currentDependenciaId ? '' : 'unique:dependencias,nombre',
            ],
            'dependenciaDescripcion' => 'nullable|string|max:1000',
        ];
    }

    // Mensajes de validación personalizados
    protected function messages()
    {
        return [
            'fecha_emision.required' => 'La fecha de emisión es obligatoria.',
            'fecha_emision.date' => 'La fecha de emisión debe ser una fecha válida.',
            'persona_id.required' => 'Debe seleccionar una persona.',
            'persona_id.exists' => 'La persona seleccionada no es válida.',
            'beneficio_id.required' => 'Debe seleccionar un beneficio.',
            'beneficio_id.exists' => 'El beneficio seleccionado no es válido.',
            'cantidad_entregada.required' => 'La cantidad a retirar es obligatoria.',
            'cantidad_entregada.integer' => 'La cantidad a retirar debe ser un número entero.',
            'cantidad_entregada.min' => 'La cantidad a retirar debe ser al menos 1.',
            'firmante.required' => 'El nombre del firmante es obligatorio.',
            'firmante.string' => 'El nombre del firmante debe ser una cadena de texto.',
            'firmante.max' => 'El nombre del firmante no puede exceder los 255 caracteres.',
            'observaciones_adicionales.string' => 'Las observaciones deben ser texto.',
            'observaciones_adicionales.max' => 'Las observaciones no pueden exceder los 1000 caracteres.',
            'dependenciaNombre.required' => 'El nombre de la dependencia es obligatorio.',
            'dependenciaNombre.unique' => 'El nombre de la dependencia ya existe.',
            'dependenciaNombre.string' => 'El nombre de la dependencia debe ser una cadena de texto.',
            'dependenciaNombre.max' => 'El nombre de la dependencia no puede exceder los 255 caracteres.',
            'dependenciaDescripcion.string' => 'La descripción de la dependencia debe ser texto.',
            'dependenciaDescripcion.max' => 'La descripción de la dependencia no puede exceder los 1000 caracteres.',
        ];
    }


    public function updated($propertyName)
    {
        // Validar en tiempo real si es necesario
        // Aquí no necesitamos pasar 'on' porque las reglas se definen en rules()
        $this->validateOnly($propertyName);
    }

    /**
     * Guarda o actualiza una Nota de Retiro.
     */
    public function saveNotaRetiro()
    {
        // Aquí se llamará al método rules() para obtener las reglas
        $this->validate();

        try {
            $data = [
                'fecha_emision' => $this->fecha_emision,
                'persona_id' => $this->persona_id,
                'beneficio_id' => $this->beneficio_id,
                'cantidad_entregada' => $this->cantidad_entregada,
                'firmante' => $this->firmante,
                'contenido' => $this->observaciones_adicionales,
            ];

            if ($this->modoEdicion) {
                $notaRetiro = NotaRetiro::findOrFail($this->notaRetiroId);
                $notaRetiro->update($data);
                $this->dispatch('show-update-register');
            } else {
                NotaRetiro::create($data);
                $this->dispatch('show-add-register');
            }

            $this->resetForm();
            $this->dispatch('refresh-select2');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('error-message', ['message' => 'Error de validación: ' . $e->getMessage()]);
            throw $e;
        } catch (\Exception $e) {
            $this->dispatch('error-message', ['message' => 'Error al guardar la nota de retiro: ' . $e->getMessage()]);
        }
    }

    /**
     * Carga una Nota de Retiro para edición.
     */
    public function editNotaRetiro($id)
    {
        $notaRetiro = NotaRetiro::findOrFail($id);
        $this->notaRetiroId = $notaRetiro->id;
        $this->fecha_emision = $notaRetiro->fecha_emision->format('Y-m-d');
        $this->persona_id = $notaRetiro->persona_id;
        $this->beneficio_id = $notaRetiro->beneficio_id;
        $this->cantidad_entregada = $notaRetiro->cantidad_entregada;
        $this->firmante = $notaRetiro->firmante;
        $this->observaciones_adicionales = $notaRetiro->contenido;
        $this->modoEdicion = true;

        $this->dispatch('refresh-select2');
    }

    /**
     * Elimina una Nota de Retiro.
     */
    #[On('deleteConfirmed')]
    public function deleteNotaRetiro()
    {
        try {
            NotaRetiro::destroy($this->notaRetiroIdToDelete);
            $this->dispatch('show-delete-register');
        } catch (\Exception $e) {
            $this->dispatch('error-message', ['message' => 'Error al eliminar la nota de retiro: ' . $e->getMessage()]);
        } finally {
            $this->reset(['notaRetiroIdToDelete']);
        }
    }

    /**
     * Limpia el formulario.
     */
    public function resetForm()
    {
        $this->reset([
            'notaRetiroId',
            'modoEdicion',
            'persona_id',
            'beneficio_id',
            'cantidad_entregada',
            'firmante',
            'observaciones_adicionales',
            'notaRetiroIdToDelete',
        ]);
        $this->fecha_emision = Carbon::now()->format('Y-m-d');
        $this->resetValidation();
        $this->dispatch('refresh-select2');
    }

    // Métodos para la gestión de dependencias
    public function openDependenciaModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['dependenciaNombre', 'dependenciaDescripcion']);
        $this->currentDependenciaId = $id;

        if ($id) {
            $dependencia = Dependencia::findOrFail($id);
            $this->dependenciaNombre = $dependencia->nombre;
            $this->dependenciaDescripcion = $dependencia->descripcion;
        }
        $this->dispatch('open-dependencia-modal');
    }

    public function closeDependenciaModal()
    {
        $this->dispatch('close-dependencia-modal');
        $this->reset(['currentDependenciaId', 'dependenciaNombre', 'dependenciaDescripcion']);
        $this->resetValidation();
    }

    public function saveDependencia()
    {
        // La validación se realiza aquí usando validate() que llama a rules()
        $this->validate();

        try {
            if ($this->currentDependenciaId) {
                $dependencia = Dependencia::findOrFail($this->currentDependenciaId);
                $dependencia->update([
                    'nombre' => $this->dependenciaNombre,
                    'descripcion' => $this->dependenciaDescripcion,
                ]);
                $this->dispatch('show-update-dependencia');
            } else {
                Dependencia::create([
                    'nombre' => $this->dependenciaNombre,
                    'descripcion' => $this->dependenciaDescripcion,
                ]);
                $this->dispatch('show-add-dependencia');
            }
            $this->closeDependenciaModal();
            $this->dispatch('refresh-select2');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('error-message', ['message' => 'Error de validación de dependencia: ' . $e->getMessage()]);
            throw $e;
        } catch (\Exception $e) {
            $this->dispatch('error-message', ['message' => 'Error al guardar la dependencia: ' . $e->getMessage()]);
        }
    }

    #[On('confirmDeleteDependencia')]
    public function deleteDependencia($id)
    {
        try {
            Dependencia::destroy($id);
            $this->dispatch('show-delete-dependencia');
        } catch (\Illuminate\Database\QueryException $e) {
            $this->dispatch('show-dependencia-in-use-error');
        } catch (\Exception $e) {
            $this->dispatch('error-message', ['message' => 'Error al eliminar la dependencia: ' . $e->getMessage()]);
        } finally {
            $this->reset(['dependenciaIdToDelete']);
            $this->dispatch('refresh-select2');
        }
    }

    public function render()
    {
        $personas = Persona::orderBy('primer_nombre')->get();
        $beneficios = Beneficio::orderBy('descripcion')->get();
        $dependencias = Dependencia::orderBy('nombre')->get();

        $query = NotaRetiro::with(['persona', 'beneficio'])->orderBy('fecha_emision', 'DESC');

        if ($this->search) {
            $query->whereHas('persona', function ($q) {
                $q->where('primer_nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('primer_apellido', 'like', '%' . $this->search . '%')
                  ->orWhere('cedula', 'like', '%' . $this->search . '%');
            })->orWhereHas('beneficio', function ($q) {
                $q->where('descripcion', 'like', '%' . $this->search . '%');
            })->orWhere('contenido', 'like', '%' . $this->search . '%');
        }

        $notasRetiro = $query->paginate($this->perPage);

        return view('livewire.gestionar-notas-retiro', [
            'personas' => $personas,
            'beneficios' => $beneficios,
            'dependencias' => $dependencias,
            'notasRetiro' => $notasRetiro,
        ]);
    }
}