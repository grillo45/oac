<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Validate; // Todavía se usa para las otras reglas
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Models\Comunicacion;
use Carbon\Carbon;

class GestionOficios extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public $search = '';

    public $oficioId; // Para edición
    public $modoEdicion = false;

    // Propiedades del formulario
    // Aquí solo se dejan las validaciones simples, las condicionales van en rules()
    #[Validate('required', message: 'El número correlativo es requerido.')]
    public $numero_documento;

    #[Validate('required', message: 'La fecha de emisión es requerida.')]
    public $fecha_emision; // Editable solo por Super Admin

    #[Validate('required', message: 'El asunto del oficio es requerido.')]
    public $asunto;

    public $firmante;
    public $destinatario;
    public $contenido_editable_oficio; // Campo para texto adicional editable si lo necesitas

    public function mount()
    {
        $this->fecha_emision = now()->toDateString();
    }

    protected function rules()
    {
        // Esta es la forma correcta de manejar la validación unique para creación y edición
        $rules = [
            'numero_documento' => [
                'required',
                'string',
                'max:255',
                // Condición para unique: si estamos editando (oficioId existe), ignoramos ese ID.
                // Si estamos creando (oficioId es null), la regla se aplica normalmente (debe ser único en toda la tabla).
                'unique:comunicaciones,numero_documento' . ($this->oficioId ? ',' . $this->oficioId : ''),
            ],
            'fecha_emision' => 'required|date',
            'asunto' => 'required|string|min:5|max:255', // Añadí un max para el asunto también
            'firmante' => 'nullable|string|max:255',
            'destinatario' => 'nullable|string|max:255',
            'contenido_editable_oficio' => 'nullable|string|max:1000',
        ];

        return $rules;
    }

    public function resetForm()
    {
        $this->reset(['oficioId', 'modoEdicion', 'numero_documento', 'asunto', 'firmante', 'destinatario', 'contenido_editable_oficio']);
        $this->fecha_emision = now()->toDateString();
        $this->resetValidation();
    }

    public function edit($id)
    {
        $oficio = Comunicacion::where('tipo_documento', 'oficio')->findOrFail($id);
        $this->oficioId = $oficio->id;
        $this->numero_documento = $oficio->numero_documento;
        $this->fecha_emision = $oficio->fecha_emision->toDateString();
        $this->asunto = $oficio->asunto;
        $this->firmante = $oficio->firmante;
        $this->destinatario = $oficio->destinatario;
        $this->contenido_editable_oficio = $oficio->contenido;
        $this->modoEdicion = true;
    }

    public function saveOficio()
    {
        // Validar la fecha si NO es super admin y la fecha no es la actual
        // NOTA: 'auth()->user()->hasRole('super_admin')' es un placeholder.
        // Debes reemplazarlo con tu lógica real de roles/permisos.
        if (auth()->check() && !auth()->user()->hasRole('super_admin')) {
            if ($this->fecha_emision !== now()->toDateString()) {
                session()->flash('error_fecha', 'No tiene permisos para modificar la fecha de emisión a un día diferente al actual.');
                return;
            }
        }

        $this->validate();

        if ($this->oficioId) {
            // Actualizar
            $oficio = Comunicacion::findOrFail($this->oficioId);
            $oficio->update([
                'numero_documento' => strtoupper($this->numero_documento),
                'fecha_emision' => $this->fecha_emision,
                'asunto' => strtoupper($this->asunto),
                'firmante' => strtoupper($this->firmante),
                'destinatario' => strtoupper($this->destinatario),
                'contenido' => $this->contenido_editable_oficio,
            ]);
            $this->dispatch('show-update-register');
        } else {
            // Crear
            Comunicacion::create([
                'tipo_documento' => 'oficio',
                'numero_documento' => strtoupper($this->numero_documento),
                'fecha_emision' => $this->fecha_emision,
                'asunto' => strtoupper($this->asunto),
                'firmante' => strtoupper($this->firmante),
                'destinatario' => strtoupper($this->destinatario),
                'contenido' => $this->contenido_editable_oficio,
            ]);
            $this->dispatch('show-add-register');
        }

        $this->resetForm();
    }

    public function downloadPdf($id)
    {
        $oficio = Comunicacion::where('tipo_documento', 'oficio')->findOrFail($id);

        $data = [
            'oficio' => $oficio,
            'nombre_oficina' => 'OFICINA DE ATENCIÓN AL CIUDADANO', // Datos fijos para la plantilla
        ];

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdfs.oficio_template', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Oficio_' . $oficio->numero_documento . '.pdf');
    }

    #[On('deleteConfirmed')]
    public function deleteOficio($id)
    {
        Comunicacion::where('tipo_documento', 'oficio')->findOrFail($id)->delete();
        $this->dispatch('show-delete-register');
        $this->resetPage();
    }

    public function render()
    {
        $oficios = Comunicacion::where('tipo_documento', 'oficio')
            ->when($this->search, function ($query) {
                $query->where('asunto', 'like', '%' . $this->search . '%')
                      ->orWhere('numero_documento', 'like', '%' . $this->search . '%')
                      ->orWhere('firmante', 'like', '%' . $this->search . '%') // Añadido
                      ->orWhere('destinatario', 'like', '%' . $this->search . '%'); // Añadido
            })
            ->orderBy('fecha_emision', 'desc')
            ->paginate(10);

        return view('livewire.gestion-oficios', [
            'oficios' => $oficios,
        ]);
    }
}