<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionBeneficioItem extends Model
{
    use HasFactory;

    // Si tu tabla se llama 'asignacion_beneficio_items' (plural), no necesitas esta línea
    // protected $table = 'asignacion_beneficio_items';

    protected $fillable = [
        'entrega_id',
        'beneficio_id',
        'cantidad',
    ];

    // Define la relación con la Entrega a la que pertenece este ítem
    public function entrega()
    {
        return $this->belongsTo(Entrega::class);
    }

    // Define la relación con el Beneficio específico de este ítem
    public function beneficio()
    {
        return $this->belongsTo(Beneficio::class);
    }
}