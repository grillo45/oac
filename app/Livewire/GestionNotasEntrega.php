<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Models\Comunicacion;
use App\Models\Persona;
use App\Models\Beneficio;
use Carbon\Carbon;

/**
 * Componente Livewire para la gestión de Notas de Entrega.
 * Permite crear, editar, eliminar, buscar y descargar PDFs de Notas de Entrega.
 */
class GestionNotasEntrega extends Component
{
    // Trait para la paginación de resultados
    use WithPagination;

    // Propiedad para la búsqueda, sincronizada con la URL
    #[Url(as: 'q')]
    public $search = '';

    // ID de la Nota de Entrega para edición
    public $notaEntregaId;
    // Bandera para indicar si se está en modo edición
    public $modoEdicion = false;

    // Propiedad para almacenar el ID de la nota a eliminar (soluciona el error)
    public $notaEntregaIdToDelete;

    // Propiedades del formulario con reglas de validación
    #[Validate('required', message: 'La fecha de emisión es requerida.')]
    public $fecha_emision;

    #[Validate('required', message: 'Seleccione una Persona.')]
    public $persona_id;

    #[Validate('required', message: 'Seleccione un Beneficio.')]
    public $beneficio_id;

    #[Validate('required', message: 'La fecha efectiva de entrega es requerida.')]
    public $fecha_efectiva_beneficio;

    #[Validate('nullable|integer|min:0', message: 'La cantidad debe ser un número entero positivo.')]
    public $cantidad_entregada; // Editable: cantidad de proteinas o bolsas

    #[Validate('nullable|string|max:500', message: 'Las observaciones son demasiado largas.')]
    public $observaciones_adicionales; // Para cualquier texto adicional que se quiera añadir

    public $firmante;

    // Listas para los selectores de personas y beneficios
    public $personas = [];
    public $beneficios = [];

    /**
     * Método que se ejecuta al inicializar el componente.
     * Establece las fechas por defecto y carga las listas de personas y beneficios.
     */
    public function mount()
    {
        $this->fecha_emision = now()->toDateString();
        $this->fecha_efectiva_beneficio = now()->toDateString();
        // Optimizar carga: solo seleccionar los campos necesarios
        $this->personas = Persona::orderBy('primer_apellido')->get(['id', 'primer_nombre', 'primer_apellido', 'cedula']);
        $this->beneficios = Beneficio::orderBy('descripcion')->get(['id', 'descripcion']);
    }

    /**
     * Define las reglas de validación para las propiedades del formulario.
     *
     * @return array
     */
    protected function rules()
    {
        return [
            'fecha_emision' => 'required|date',
            'persona_id' => 'required|exists:personas,id',
            'beneficio_id' => 'required|exists:beneficios,id',
            'fecha_efectiva_beneficio' => 'required|date',
            'cantidad_entregada' => 'nullable|integer|min:0',
            'observaciones_adicionales' => 'nullable|string|max:500',
            'firmante' => 'nullable|string|max:255',
        ];
    }

    /**
     * Resetea el formulario a su estado inicial.
     */
    public function resetForm()
    {
        $this->reset(['notaEntregaId', 'modoEdicion', 'persona_id', 'beneficio_id', 'cantidad_entregada', 'observaciones_adicionales', 'firmante']);
        $this->fecha_emision = now()->toDateString();
        $this->fecha_efectiva_beneficio = now()->toDateString();
        $this->resetValidation(); // Resetea los mensajes de validación
    }

    /**
     * Carga los datos de una Nota de Entrega específica para su edición.
     *
     * @param int $id El ID de la Nota de Entrega a editar.
     */
    public function edit($id)
    {
        $nota = Comunicacion::where('tipo_documento', 'nota_entrega')->findOrFail($id);
        $this->notaEntregaId = $nota->id;
        $this->fecha_emision = $nota->fecha_emision->toDateString();
        $this->persona_id = $nota->persona_id;
        $this->beneficio_id = $nota->beneficio_id;
        $this->fecha_efectiva_beneficio = $nota->fecha_efectiva_beneficio->toDateString();
        $this->cantidad_entregada = $nota->cantidad_entregada;
        $this->observaciones_adicionales = $nota->contenido; // Asumimos que 'contenido' guarda las observaciones
        $this->firmante = $nota->firmante;
        $this->modoEdicion = true;
    }

    /**
     * Guarda una nueva Nota de Entrega o actualiza una existente.
     */
    public function saveNotaEntrega()
    {
        $this->validate(); // Ejecuta la validación de las propiedades

        if ($this->notaEntregaId) {
            // Actualizar una Nota de Entrega existente
            $nota = Comunicacion::findOrFail($this->notaEntregaId);
            $nota->update([
                'fecha_emision' => $this->fecha_emision,
                'persona_id' => $this->persona_id,
                'beneficio_id' => $this->beneficio_id,
                'fecha_efectiva_beneficio' => $this->fecha_efectiva_beneficio,
                'cantidad_entregada' => $this->cantidad_entregada,
                'contenido' => $this->observaciones_adicionales, // Guardar las observaciones aquí
                'firmante' => strtoupper($this->firmante), // Convertir a mayúsculas
            ]);
            // Emitir evento para mostrar notificación de actualización
            $this->dispatch('show-update-register');
        } else {
            // Crear una nueva Nota de Entrega
            Comunicacion::create([
                'tipo_documento' => 'nota_entrega', // Tipo de documento fijo
                'fecha_emision' => $this->fecha_emision,
                'persona_id' => $this->persona_id,
                'beneficio_id' => $this->beneficio_id,
                'fecha_efectiva_beneficio' => $this->fecha_efectiva_beneficio,
                'cantidad_entregada' => $this->cantidad_entregada,
                'contenido' => $this->observaciones_adicionales, // Guardar las observaciones aquí
                'firmante' => strtoupper($this->firmante), // Convertir a mayúsculas
            ]);
            // Emitir evento para mostrar notificación de creación
            $this->dispatch('show-add-register');
        }

        $this->resetForm(); // Resetea el formulario después de guardar
    }

    /**
     * Descarga un PDF de la Nota de Entrega.
     * Requiere que 'dompdf.wrapper' esté configurado en Laravel.
     *
     * @param int $id El ID de la Nota de Entrega a descargar.
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function downloadPdf($id)
    {
        $nota = Comunicacion::where('tipo_documento', 'nota_entrega')
                            ->with(['persona', 'beneficio']) // Cargar relaciones
                            ->findOrFail($id);

        $data = [
            'nota' => $nota,
            'nombre_oficina' => 'OFICINA DE ATENCIÓN AL CIUDADANO', // Nombre de la oficina fijo
        ];

        // Cargar la vista de PDF con los datos
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdfs.nota_entrega_template', $data);

        // Descargar el PDF
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Nota_Entrega_' . $nota->persona->cedula . '_' . Carbon::now()->format('YmdHis') . '.pdf');
    }

    /**
     * Elimina una Nota de Entrega.
     * Escucha el evento 'deleteConfirmed' para confirmar la eliminación.
     *
     * @param int $id El ID de la Nota de Entrega a eliminar.
     */
    #[On('deleteConfirmed')]
    public function deleteNotaEntrega($id)
    {
        Comunicacion::where('tipo_documento', 'nota_entrega')->findOrFail($id)->delete();
        // Emitir evento para mostrar notificación de eliminación
        $this->dispatch('show-delete-register');
        $this->resetPage(); // Resetea la paginación después de eliminar
    }

    /**
     * Renderiza la vista del componente.
     * Recupera las Notas de Entrega con filtros de búsqueda y paginación.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        $notasEntrega = Comunicacion::where('tipo_documento', 'nota_entrega')
            ->when($this->search, function ($query) {
                // Aplicar filtro de búsqueda
                $query->where('contenido', 'like', '%' . $this->search . '%')
                      ->orWhereHas('persona', function ($q) {
                          $q->where('primer_nombre', 'like', '%' . $this->search . '%')
                            ->orWhere('primer_apellido', 'like', '%' . $this->search . '%')
                            ->orWhere('cedula', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('beneficio', function ($q) {
                          $q->where('descripcion', 'like', '%' . $this->search . '%');
                      });
            })
            ->with(['persona', 'beneficio']) // Cargar relaciones para evitar N+1
            ->orderBy('fecha_emision', 'desc') // Ordenar por fecha de emisión descendente
            ->paginate(10); // Paginación de 10 resultados por página

        return view('livewire.gestion-notas-entrega', [
            'notasEntrega' => $notasEntrega,
            'personas' => $this->personas,
            'beneficios' => $this->beneficios,
        ]);
    }
}