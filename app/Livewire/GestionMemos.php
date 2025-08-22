<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Models\Comunicacion;
use Carbon\Carbon;

class GestionMemos extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public $search = '';

    public $memoId; // Para edición
    public $modoEdicion = false;

    // Propiedades del formulario
    // Se elimina el atributo 'on' de aquí. La lógica de 'unique' se maneja en rules().
    #[Validate('required', message: 'El número de Memo es requerido.')]
    public $numero_documento;

    #[Validate('required', message: 'La fecha de emisión es requerida.')]
    public $fecha_emision;

    #[Validate('required', message: 'El asunto del Memo es requerido.')]
    public $asunto;

    public $firmante;
    public $destinatario;
    public $contenido_editable_memo; // Campo para texto adicional editable si lo necesitas

    public function mount()
    {
        $this->fecha_emision = now()->toDateString(); // Fecha actual por defecto
    }

    // --- Reglas de validación ajustadas ---
    protected function rules()
    {
        return [
            'numero_documento' => [
                'required',
                'string',
                'max:255',
                // Esta es la parte crucial: la regla 'unique' se ajusta condicionalmente.
                // Si estamos editando ($this->memoId tiene un valor), ignoramos el propio ID.
                // Si estamos creando ($this->memoId es null), se asegura que el número sea único en toda la tabla.
                'unique:comunicaciones,numero_documento' . ($this->memoId ? ',' . $this->memoId : ''),
                'regex:/^[a-zA-Z0-9\s\-\_]+$/', // Opcional: Permite letras, números, espacios, guiones y guiones bajos.
            ],
            'fecha_emision' => 'required|date',
            'asunto' => 'required|string|min:5|max:255', // Añadido max:255 para consistencia
            'firmante' => 'nullable|string|max:255',
            'destinatario' => 'nullable|string|max:255',
            'contenido_editable_memo' => 'nullable|string|max:1000',
        ];
    }
    // ----------------------------------------

    public function resetForm()
    {
        $this->reset(['memoId', 'modoEdicion', 'numero_documento', 'asunto', 'firmante', 'destinatario', 'contenido_editable_memo']);
        $this->fecha_emision = now()->toDateString();
        $this->resetValidation();
    }

    public function edit($id)
    {
        $memo = Comunicacion::where('tipo_documento', 'memo')->findOrFail($id);
        $this->memoId = $memo->id;
        $this->numero_documento = $memo->numero_documento;
        $this->fecha_emision = $memo->fecha_emision->toDateString();
        $this->asunto = $memo->asunto;
        $this->firmante = $memo->firmante;
        $this->destinatario = $memo->destinatario;
        $this->contenido_editable_memo = $memo->contenido; // Cargar el contenido si lo almacenaste
        $this->modoEdicion = true;
    }

    public function saveMemo()
    {
        $this->validate(); // Esto llamará al método rules() de arriba.

        if ($this->memoId) {
            // Actualizar
            $memo = Comunicacion::findOrFail($this->memoId);
            $memo->update([
                'numero_documento' => strtoupper($this->numero_documento),
                'fecha_emision' => $this->fecha_emision,
                'asunto' => strtoupper($this->asunto),
                'firmante' => strtoupper($this->firmante),
                'destinatario' => strtoupper($this->destinatario),
                'contenido' => $this->contenido_editable_memo, // Guardar el contenido editable
            ]);
            $this->dispatch('show-update-register');
        } else {
            // Crear
            Comunicacion::create([
                'tipo_documento' => 'memo',
                'numero_documento' => strtoupper($this->numero_documento),
                'fecha_emision' => $this->fecha_emision,
                'asunto' => strtoupper($this->asunto),
                'firmante' => strtoupper($this->firmante),
                'destinatario' => strtoupper($this->destinatario),
                'contenido' => $this->contenido_editable_memo, // Guardar el contenido editable
            ]);
            $this->dispatch('show-add-register');
        }

        $this->resetForm();
    }

    public function downloadPdf($id)
    {
        $memo = Comunicacion::where('tipo_documento', 'memo')->findOrFail($id);

        $data = [
            'memo' => $memo,
            'nombre_oficina' => 'OFICINA DE ATENCIÓN AL CIUDADANO', // Si quieres que esto aparezca en la plantilla del Memo
        ];

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdfs.memo_template', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Memo_' . $memo->numero_documento . '.pdf');
    }

    #[On('deleteConfirmed')]
    public function deleteMemo($id)
    {
        Comunicacion::where('tipo_documento', 'memo')->findOrFail($id)->delete();
        $this->dispatch('show-delete-register');
        $this->resetPage(); // Resetear paginación si se elimina un elemento
    }

    public function render()
    {
        $memos = Comunicacion::where('tipo_documento', 'memo')
            ->when($this->search, function ($query) {
                $query->where('asunto', 'like', '%' . $this->search . '%')
                      ->orWhere('numero_documento', 'like', '%' . $this->search . '%')
                      ->orWhere('firmante', 'like', '%' . $this->search . '%') // Añadido para búsqueda
                      ->orWhere('destinatario', 'like', '%' . $this->search . '%'); // Añadido para búsqueda
            })
            ->orderBy('fecha_emision', 'desc')
            ->paginate(10);

        return view('livewire.gestion-memos', [
            'memos' => $memos,
        ]);
    }
}