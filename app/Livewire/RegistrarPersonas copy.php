<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

use App\Models\Persona;
use App\Models\Estado;
use App\Models\Municipio;
use App\Models\Parroquia;

class RegistrarPersonas extends Component
{


    public $nacionalidad;
    
    #[Validate('required|integer|unique:personas|min:6')]
    public $cedula;

    #[Validate('required|alpha')]
    public $primer_apellido;

    #[Validate('required|alpha')]
    public $segundo_apellido;

    #[Validate('required|alpha')]
    public $primer_nombre;

    #[Validate('required|alpha')]
    public $segundo_nombre;


    public $consejo_comunal;

    public $clap;
    

    public $estado;

    #[Validate('required|alpha')]
    public $municipio;

    #[Validate('required|alpha')]
    public $parroquia;

    #[Validate('integer|integer')]
    public $carga_adultos;

    #[Validate('required|integer')]
    public $carga_menores;

    #[Validate('required')]
    public $direccion;

    #[Validate('required')]
    public $telefono;


    public $listaEstados;
    public $listaMunicipios = [];
    public $listaParroquias = [];

    public $selectedEstado;
    public $selectedMunicipio;
    public $selectedParroquia;
    
    //
    public function mount(){
        $this->listaEstados = Estado::all();
        $this->listaMunicipios = collect();
        $this->listaParroquias = collect();
    }    
    
    //
    public function save() 
    {

        Persona::create([
            'nacionalidad' =>  $this->nacionalidad,
            'cedula' => $this->cedula,
            'primer_apellido' => $this->primer_apellido,
            'segundo_apellido' => $this->segundo_apellido,
            'primer_nombre' => $this->primer_nombre,
            'segundo_nombre' => $this->segundo_nombre,
            'consejo_comunal' => $this->consejo_comunal,
            'clap' => $this->clap,
            'estado' => $this->estado,
            'municipio' => $this->municipio,
            'parroquia' => $this->parroquia,
            'carga_adultos' => $this->carga_adultos,
            'carga_menores' => $this->carga_menores,
            'direccion' => $this->direccion,
            'telefono' => $this->telefono,
        ]);

        $this->dispatch('show-add-register');
        $this->reset();
    }
    

    public function render()
    {
        return view('livewire.registrar-personas');
    }
}
