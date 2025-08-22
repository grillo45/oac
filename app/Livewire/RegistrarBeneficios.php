<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;

use App\Models\Beneficio; // Asegúrate de que el modelo Beneficio esté importado

class RegistrarBeneficios extends Component
{
    use WithPagination;

    #[Url(as:'s')]
    public $search = ''; // Propiedad para el campo de búsqueda

    // Propiedad para el tipo de beneficio en el formulario de registro (nuevo beneficio)
    #[Validate('required')] // El tipo de beneficio será obligatorio al crear
    public $tipo_beneficio_nuevo; // Nombre diferente para evitar conflictos con el filtro

    // Propiedad para la descripción del beneficio en el formulario de registro
    #[Validate('required|unique:beneficios|min:3')]
    public $descripcion;
    
    public $delete_id; // Propiedad para almacenar el ID del beneficio a eliminar

    public $beneficioEditId; // Propiedad para almacenar el ID del beneficio en edición

    // Propiedad para el filtro de tipo de beneficio en la lista
    #[Url(as:'t')]
    public $filter_tipo_beneficio = ''; // Vacío por defecto (mostrar todos los tipos)

    // Definición de los tipos de beneficio disponibles (usados en selectores y validación)
    // Actualizado para incluir POLLO y MORTADELA como tipos propios.
    public $tiposBeneficio = [
        'ALIMENTO',
        'POLLO', // Nuevo tipo de beneficio
        'MORTADELA', // Nuevo tipo de beneficio
        'MEDICAMENTOS',
        'INSUMO MEDICO',
        'EQUIPOS MEDICO',
    ];

    // Array para almacenar los datos del beneficio que se está editando
    // No incluye 'stock' aquí, ya que se gestiona por separado.
    public $beneficioEdit = ([
        'id' => '',
        'descripcion' => '',
        'tipo_beneficio' => '',
    ]);

    /**
     * Método para guardar un nuevo beneficio.
     * El stock se inicializa en 0 al momento de la creación.
     */
    public function save()
    {
        // Validar tanto la descripción como el nuevo tipo de beneficio
        $this->validate([
            'descripcion' => 'required|unique:beneficios|min:3',
            'tipo_beneficio_nuevo' => 'required|in:' . implode(',', $this->tiposBeneficio), // Valida que el tipo sea uno de los definidos
        ]);
        
        // Crear el nuevo beneficio en la base de datos
        // El stock se inicializa en 0, ya que se gestionará en un componente aparte.
        Beneficio::create(
            [
                'descripcion' => strtoupper($this->descripcion), // Convertir a mayúsculas
                'tipo_beneficio' => strtoupper($this->tipo_beneficio_nuevo), // Guardar el tipo de beneficio en mayúsculas
                'stock' => 0, // Inicializa el stock en 0 al crear el beneficio
            ]
        );

        // Limpiar los campos del formulario después de guardar
        $this->descripcion = '';
        $this->tipo_beneficio_nuevo = '';
        
        // Emitir evento para mostrar notificación de éxito (SweetAlert)
        $this->dispatch('show-add-register');
    }

    /**
     * Método para cargar los datos de un beneficio específico para su edición.
     */
    public function edit($beneficioId)
    {
        $this->resetValidation(); // Limpiar validaciones previas
        $this->beneficioEditId = $beneficioId; // Almacenar el ID del beneficio a editar
        $beneficio = Beneficio::find($beneficioId); // Buscar el beneficio en la base de datos

        // Asignar los datos del beneficio al array de edición
        // No se carga 'stock' aquí.
        $this->beneficioEdit['id'] = $beneficio->id;
        $this->beneficioEdit['descripcion'] = $beneficio->descripcion;
        $this->beneficioEdit['tipo_beneficio'] = $beneficio->tipo_beneficio;

        // Emitir evento para mostrar el modal de edición (manejado por JS en la vista)
        $this->dispatch('edit');
    }

    /**
     * Método para confirmar la actualización (muestra SweetAlert antes de actualizar).
     */
    public function updateConfirmation()
    {
        $this->dispatch('show-update-register');
    }

    /**
     * Método para actualizar un beneficio (se ejecuta después de la confirmación de SweetAlert).
     */
    #[On('updateConfirmed')]
    public function update()
    {
        // Validar los datos del beneficio en edición
        // No se valida 'stock' aquí.
        $this->validate([
            'beneficioEdit.descripcion' => 'required|min:3|unique:beneficios,descripcion,' . $this->beneficioEditId, // Ignorar el ID actual para la validación 'unique'
            'beneficioEdit.tipo_beneficio' => 'required|in:' . implode(',', $this->tiposBeneficio), // Valida que el tipo sea uno de los definidos
        ]);

        $beneficio = Beneficio::find($this->beneficioEditId); // Buscar el beneficio a actualizar

        // Actualizar los datos del beneficio
        // No se actualiza 'stock' aquí.
        $beneficio->update([
            'descripcion' => strtoupper($this->beneficioEdit['descripcion']), // Convertir a mayúsculas
            'tipo_beneficio' => strtoupper($this->beneficioEdit['tipo_beneficio']), // Actualizar el tipo de beneficio en mayúsculas
        ]);

        // Emitir evento para mostrar notificación de éxito (SweetAlert)
        $this->dispatch('update-register');
    }

    /**
     * Método para confirmar la eliminación (muestra SweetAlert antes de eliminar).
     */
    public function deleteConfirmation($Id)
    {
        $this->delete_id = $Id; // Almacenar el ID del beneficio a eliminar
        $this->dispatch('show-delete-confirmation');
    }

    /**
     * Método para eliminar un beneficio (se ejecuta después de la confirmación de SweetAlert).
     */
    #[On('deleteConfirmed')]
    public function destroy()
    {
        $beneficio = Beneficio::find($this->delete_id); // Buscar el beneficio a eliminar
        $beneficio->delete(); // Eliminar el beneficio

        // Emitir evento para mostrar notificación de éxito (SweetAlert)
        $this->dispatch('delete-register');
    }
    
    /**
     * Método de renderización de la vista.
     */
    public function render()
    {
        $query = Beneficio::orderBy('id', 'ASC'); // Iniciar la consulta ordenando por ID

        // Aplicar filtro por búsqueda si la propiedad 'search' tiene un valor
        if ($this->search) {
            $query->where('descripcion', 'like', '%' . $this->search . '%');
        }

        // Aplicar filtro por tipo de beneficio si la propiedad 'filter_tipo_beneficio' tiene un valor
        if ($this->filter_tipo_beneficio) {
            $query->where('tipo_beneficio', $this->filter_tipo_beneficio);
        }

        // Devolver la vista con los beneficios paginados y los tipos de beneficio disponibles
        return view('livewire.registrar-beneficios', [
            'beneficios' => $query->paginate(10, pageName:'pageBeneficio'), // Paginación de 10 elementos por página
            'tiposBeneficio' => $this->tiposBeneficio, // Pasar los tipos de beneficio a la vista para los selectores
        ]);
    }
}