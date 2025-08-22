<?php

namespace App\Livewire;
use Carbon\Carbon;
use Livewire\WithPagination;


use App\Models\Entrega;
use App\Models\Persona;
use App\Models\Beneficio;

use Livewire\Component;

class ConsultaGeneral extends Component
{

    use WithPagination;

    public $fechaIni;
    public $fechaFin;
    public $entregas;
    public $personas;




    public function consulta()
    {

        $this->dispatch('show-datatables');
        $this->entregas = Persona::select('historicos.id', 
                'personas.nacionalidad', 
                'personas.cedula', 
                'personas.primer_nombre', 
                'personas.primer_apellido',
                'beneficios.descripcion', 
                'historicos.fecha_entrega', 
                'historicos.beneficio_id', 
                'beneficios.descripcion')
                ->Join('historicos', 'historicos.persona_id', '=', 'personas.id')
                ->Join('beneficios', 'historicos.beneficio_id', '=', 'beneficios.id')
                ->whereBetween('historicos.fecha_entrega', [$this->fechaIni, $this->fechaFin])
                ->orderBy('historicos.fecha_entrega')
                ->get();       

    }


    public function render()
    {
        return view('livewire.consulta-general', ['VfechaIni'=> $this->fechaIni , 'VfechaFin' =>  $this->fechaFin ] );
    }
}
