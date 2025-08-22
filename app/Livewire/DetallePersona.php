<?php

namespace App\Livewire;

use App\Models\Persona;
use App\Models\Municipio;
use App\Models\Estado;
use App\Models\Parroquia;

use Livewire\Component;

class DetallePersona extends Component
{

    public $id_persona;
    public $nacionalidad;
    public $cedula;
    public $primer_apellido;
    public $segundo_apellido;
    public $primer_nombre;
    public $segundo_nombre;
    public $consejo_comunal;
    public $clap;
    public $estado;
    public $municipio;
    public $parroquia;
    public $carga_adultos;
    public $carga_menores;
    public $direccion;
    public $telefono;


    public $nombreEstado;
    public $nombreMunicipio;
    public $nombreParroquia;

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

        $regEstado =    Estado::find($registroPersona->estado);
        $regMunicipio = Municipio::find($registroPersona->municipio);
        $regParroquia = Parroquia::find($registroPersona->parroquia);

        $this->nombreEstado =    $regEstado->estado;
        $this->nombreMunicipio = $regMunicipio->municipio;
        $this->nombreParroquia = $regParroquia->parroquia;

        $registroPersona = Persona::find($id);
    }   


    public function render()
    {
        return view('livewire.detalle-persona');
    }
}
