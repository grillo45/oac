<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    use HasFactory;
    protected $table = 'historicos';
    protected $primaryKey = 'id'; // Corregido a primaryKey (camelCase)
    protected $fillable = [
        'persona_id',
        'beneficio_id',
        'fecha_entrega',
        // 'cantidad', // ¡IMPORTANTE! Se ha eliminado o se mantiene comentado porque la columna no existe en la tabla 'historicos'
    ];

    // Relación correcta: Un registro de Historico pertenece a una Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    // Relación correcta: Un registro de Historico pertenece a un Beneficio
    public function beneficio()
    {
        return $this->belongsTo(Beneficio::class, 'beneficio_id');
    }
}
