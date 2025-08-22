<?php

namespace App\Livewire;

use Livewire\Attributes\Validate; 
use Illuminate\Support\Facades\DB;

use App\Models\Persona;
use App\Models\Municipio;
use App\Models\Estado;
use App\Models\Parroquia;

use Livewire\Component;

class RegistrarPersonas extends Component
{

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

    public $buscarNac;

    #[Validate('integer', message: 'El campo Cedula solo admite acracteres numericos' )]
    public $buscarCed;

    public $key;

    public function mount()
    {
        $this->estados = Estado::all();
        $this->municipios = collect();
        $this->parroquias = collect();
    }

     
    //public function updatedEstadoId($value): void
    //{
    //    $this->municipios = Municipio::where('id_estado', $value)->get();
    //    $this->municipioId = $this->municipios->first()->id ?? null;
    //}

    //public function updatedMunicipioId($value): void
    //{
    //    $this->parroquias = Parroquia::where('id_municipio', $value)->get();
    //    $this->parroquiaId = $this->parroquias->first()->id ?? null;
    //}

    //public function buscarParroquia($value): void
    //{
    //    $this->parroquias = Parroquia::where('id_municipio', $value)->get();
    //    $this->parroquiaId = $this->parroquias->first()->id ?? null;
    //}



    //try {
    //    throw new \Exception('Seleccione la Nacionalidad');
    //} catch (Exception $e) {
    //    echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        //}          


   
   
    // Conexion a la base de datos externa
    public function cedulado() { 

        if(($this->buscarNac==null) or ($this->buscarCed==null)){
            session()->flash('status', 'Debe ingresar la Nacionalidad y la Cedula');
        }
        else {
            $cedulado = DB::connection('mysql') //->table('personas')
            ->select('select * from personas where cedula = ?  and nacionalidad= ?',[ $this->buscarCed, $this->buscarNac]);
            //->select('select * from personas where cedula = ?  and nacionalidad= ?',[substr( $this->buscar, 1, strlen($this->buscar)-1),  substr( $this->buscar, 0,1) ]);
            $this->datosCedulado = $cedulado;   
            $this->key = $cedulado;
            DB::disconnect();
    

            $this->nacionalidad = $this->key[0]->nacionalidad;
            $this->cedula = $this->key[0]->cedula;
            $this->primer_apellido = $this->key[0]->primer_apellido;
            $this->segundo_apellido = $this->key[0]->segundo_apellido;
            $this->primer_nombre = $this->key[0]->primer_nombre;
            $this->segundo_nombre = $this->key[0]->segundo_nombre;
        };
    }

    //
    public function save() 
    {

        $this->validate(); 

        Persona::create([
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
    
            $this->dispatch('show-add-register');
            $this->reset();
        }

    
    public function limpiarCampos()
        {
           $this->reset([
            'nacionalidad', 
            'cedula',
            'nacionalidad',
            'cedula',      
            'primer_apellido',
            'segundo_apellido',
            'primer_nombre',
            'segundo_nombre',
            'consejo_comunal',
            'clap',
            'estado',
            'municipio',
            'parroquia',
            'carga_adultos',
            'carga_menores',
            'direccion',
            'telefono'  
        ]);
        }

    public function render()
    {
        return view('livewire.registrar-personas');
    }
}