<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Entrega extends Model
{
    use HasFactory;

    protected $table = 'entregas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'persona_id',
        'fecha_entrega',
        'observaciones', // Asegúrate de que este campo exista en tu tabla 'entregas' si lo usas
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
    ];

    // Define la relación con el modelo Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // Define la nueva relación con los ítems de la asignación de beneficio
    // Una Entrega puede tener muchos AsignacionBeneficioItem
    public function items()
    {
        return $this->hasMany(AsignacionBeneficioItem::class);
    }

    // Las relaciones 'beneficio()' y 'entregas()' duplicadas que tenías antes
    // probablemente ya no son necesarias y pueden causar confusión.
    // Si las necesitas para algo específico, deberíamos revisarlas.
}