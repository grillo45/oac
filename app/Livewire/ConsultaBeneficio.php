<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Entrega;
use App\Models\Persona;
use App\Models\Beneficio;

class ConsultaBeneficio extends Component
{
    public $beneficios;
    public $beneficioSelected;
    public $entregas;
    public $fechaIni;
    public $fechaFin;


    //---------------------------------------------------------//
    public function mount(){
        $this->beneficios = Beneficio::all();
    }

    //---------------------------------------------------------//

    public function consulta()
    {
        //$this->dispatch('show-datatables');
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
                ->where('historicos.beneficio_id', $this->beneficioSelected) 
                ->whereBetween('historicos.fecha_entrega', [$this->fechaIni, $this->fechaFin])
                ->orderBy('historicos.fecha_entrega')
                ->get();       

    }


    //---------------------------------------------------------//
    public function render()
    {
        return view('livewire.consulta-beneficio', [    'beneficioId'=> $this->beneficioSelected,
                                                        'VfechaIni'=> $this->fechaIni , 
                                                        'VfechaFin' =>  $this->fechaFin ]);
    }
}
