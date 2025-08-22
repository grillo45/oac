<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Models\Entrega; // Modelo principal de la asignación
use App\Models\AsignacionBeneficioItem; // Nuevo modelo para los ítems de la asignación
use App\Models\Beneficio; // Para obtener la descripción del beneficio
use Carbon\Carbon; // Para manejar fechas
use Illuminate\Support\Facades\DB; // Para consultas con JOIN si es necesario

class BeneficioPersona extends Component
{
    public $personas;
    public $asignaciones; // Ahora contendrá las entregas principales con sus ítems
    public $id_persona;

    public function mount($id)
    {
        $this->id_persona = $id;

        // Cargar los datos de la persona
        $this->personas = Persona::where('id', $id)->get();

        // Cargar las entregas principales para esta persona
        // Y dentro de cada entrega, cargar sus ítems de beneficio asociados
        $this->asignaciones = Entrega::with(['items.beneficio']) // Carga la entrega, sus items, y el beneficio de cada item
            ->where('persona_id', $id)
            ->orderBy('fecha_entrega', 'DESC')
            ->get();

        // Nota: La lógica de 'reasignar' y 'historico' necesitará ser revisada
        // porque ahora una 'Entrega' puede tener múltiples 'beneficio_id' y 'cantidad'.
        // Si 'reasignar' significa re-entregar un beneficio específico,
        // deberíamos considerar cómo se maneja con la nueva estructura de ítems.
        // Por ahora, solo corregimos la carga de datos para la vista.
    }

    //---------------------------------------------------------------------------//

    // El método 'reasignar' necesita ser revisado y adaptado a la nueva estructura.
    // Actualmente, intenta actualizar 'beneficio_id' y 'cantidad' directamente en 'Entrega',
    // lo cual ya no es posible.
    // Si la intención es reasignar un beneficio específico, deberías:
    // 1. Crear una NUEVA 'Entrega' y 'AsignacionBeneficioItem' para la reasignación.
    // 2. O, si es una "actualización" de una entrega existente, esto es más complejo
    //    ya que una entrega tiene múltiples ítems.
    // Por el momento, lo dejo comentado para evitar errores, y lo revisaremos si es necesario.
    /*
    public function reasignar($beneficioId)
    {
        // Esta lógica es para la estructura antigua. Necesita ser adaptada.
        // Si 'reasignar' significa crear una nueva entrega para un beneficio específico:
        // DB::transaction(function () use ($beneficioId) {
        //     $entrega = Entrega::create([
        //         'persona_id' => $this->id_persona,
        //         'fecha_entrega' => Carbon::now(),
        //     ]);
        //
        //     AsignacionBeneficioItem::create([
        //         'entrega_id' => $entrega->id,
        //         'beneficio_id' => $beneficioId,
        //         'cantidad' => 1, // Asumimos 1 o necesitas un campo para la cantidad a reasignar
        //     ]);
        //
        //     // Decrementar stock y registrar en Historico si aplica
        // });
        // $this->dispatch('show-message');
        // $this->historico($beneficioId); // Esto también debe ser adaptado
    }
    */

    // El método 'historico' también necesita ser revisado y adaptado.
    // Si registra cada item individualmente, la lógica en AsignarBeneficios ya lo hace.
    // Si es para un propósito diferente, debe ser aclarado.
    /*
    public function historico($beneficioId)
    {
        // Lógica para registrar en el historial
    }
    */

    public function render()
    {
        return view('livewire.beneficio-persona');
    }
}