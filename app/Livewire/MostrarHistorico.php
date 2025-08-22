<?php

namespace App\Livewire;
use Illuminate\Support\Facades\DB;


use Livewire\Component;
use App\Models\Historico;
use App\Models\Persona;
use App\Models\Beneficio;


class MostrarHistorico extends Component
{

    public $historicos = '';

    public function mount(){

         //$this->historicos = Historico::select('historicos.id', 
        //'personas.cedula', 
        //'personas.primer_nombre', 
        //'personas.primer_apellido',
        //'beneficios.descripcion', 
        //'historicos.fecha_entrega', 
        //'historicos.beneficio_id', 
        //'beneficios.descripcion')
        //    ->Join('beneficios', 'historicos.beneficio_id', '=', 'beneficios.id')
        //    ->Join('personas', 'historicos.persona_id', '=', 'personas.id')
        //    ->orderBy('historicos.id')
        //    ->get('historicos.id');
    
        $this->historicos = Persona::select('historicos.id', 
            'personas.cedula', 
            'personas.primer_nombre', 
            'personas.primer_apellido',
            'beneficios.descripcion', 
            'historicos.fecha_entrega', 
            'historicos.beneficio_id', 
            'beneficios.descripcion')
                ->Join('historicos', 'historicos.persona_id', '=', 'personas.id')
                ->Join('beneficios', 'historicos.beneficio_id', '=', 'beneficios.id')
                ->orderBy('historicos.id')
                ->get('historicos.id');   
    }

    public function render()
    {
        return view('livewire.mostrar-historico');
    }
}
