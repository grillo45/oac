<?php

namespace App\Livewire;

use Livewire\Attributes\Validate; 
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

use App\Models\Persona;
use App\Models\Municipio;
use App\Models\Estado;
use App\Models\Parroquia;


use Livewire\Component;

class EditPersona extends Component
{

    public $id_persona;

    #[Validate('required', message: 'La Nacionalidad es requerida')]
    public $nacionalidad;
    
    #[Validate('required|integer|min:6|unique:personas,cedula')]
    public $cedula;

    #[Validate('required', message: 'El Primer Apellido es requerido')]
    public $primer_apellido;

    public $segundo_apellido;

    #[Validate('required', message: 'El Primer nombre es requerido')]
    public $primer_nombre;

    public $segundo_nombre;

    public $consejo_comunal;

    public $clap;

    public $estado;

    public $municipio;

    public $parroquia;

    #[Validate('required', message: 'El numero de carga de personas mayores es requerido y solo adminte numeros')]
    public $carga_adultos;

    #[Validate('required', message: 'El numero de carga de menores es requerido y solo adminte numeros')]
    public $carga_menores;

    #[Validate('required', message: 'La Direccion es requerida')]
    public $direccion;

    #[Validate('required', message: 'El numero de telefono es requerido')]
    public $telefono;

    //------   Variables para manejar los selects ------------------- //
    public $estados = [];
    public $municipios = [];
    public $parroquias = [];

    #[Validate('required', message: 'Seleccione el Estado')]
    public $estadoId;

    #[Validate('required', message: 'Seleccione el Municipio')]
    public $municipioId;
    
    #[Validate('required', message: 'Seleccione la Parroquia' )]
    public $parroquiaId;

     

    //
    public function mount($id){
        
        $registroPersona = Persona::find($id);

        $this->id_persona = $registroPersona->id;
        $this->nacionalidad = $registroPersona->nacionalidad;
        $this->cedula = $registroPersona->cedula;
        $this->primer_apellido = $registroPersona->primer_apellido;
        $this->segundo_apellido = $registroPersona->segundo_apellido;
        $this->primer_nombre = $registroPersona->primer_nombre;
        $this->segundo_nombre = $registroPersona->segundo_nombre;
        $this->consejo_comunal = $registroPersona->consejo_comunal;
        $this->clap = $registroPersona->clap;
        $this->estadoId = $registroPersona->estado;
        $this->municipioId = $registroPersona->municipio;    
        $this->parroquiaId = $registroPersona->parroquia;
        $this->carga_adultos = $registroPersona->carga_adultos;
        $this->carga_menores = $registroPersona->carga_menores;
        $this->direccion = $registroPersona->direccion;
        $this->telefono = $registroPersona->telefono;

    }    
    
    //
    public function updateConfirmation() 
    {
        
        $this->dispatch('show-update-register');
    }

    //
    #[On('updateConfirmed')]
    public function updatePersona() 
    {
        $persona = Persona::find($this->id_persona);
        $persona->update([
            'nacionalidad'     => strtoupper($this->nacionalidad),
            'cedula'           => $this->cedula,
            'primer_apellido'  => strtoupper($this->primer_apellido),
            'segundo_apellido' => strtoupper($this->segundo_apellido),
            'primer_nombre'    => strtoupper($this->primer_nombre),
            'segundo_nombre'   => strtoupper($this->segundo_nombre),
            'consejo_comunal'  => strtoupper($this->consejo_comunal),
            'clap'             => strtoupper($this->clap),
            'estado'           => $this->estadoId,
            'municipio'        => $this->municipioId,
            'parroquia'        => $this->parroquiaId,
            'carga_adultos'    => $this->carga_adultos,
            'carga_menores'    => $this->carga_menores,
            'direccion'        => strtoupper($this->direccion),
            'telefono'         => $this->telefono,
        ]);

        $this->dispatch('update-register');
    }
    //
    public function render()
    {
        return view('livewire.edit-persona');
    }
}
