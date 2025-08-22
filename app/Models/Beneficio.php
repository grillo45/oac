<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficio extends Model
{
    use HasFactory;
    protected $table = 'beneficios';
    protected $primaryKey = 'id'; // Corregido a primaryKey (camelCase)
    protected $fillable = [
        'descripcion',
        'tipo_beneficio', // Confirmado: Usamos el nombre de columna existente
        'stock',          // ¡Añadido! Para permitir la asignación masiva de stock
    ];

    // Relación con el modelo Entrega (si es necesaria, mantenida de tu código original)
    public function entregas()
    {
        return $this->hasMany('App\Models\Entrega', 'id');
    }

    // Relación con el modelo Entrega (si es necesaria, mantenida de tu código original)
    public function entrega()
    {
        return $this->belongsTo('App\Models\Entrega', 'id', 'beneficio_id');
    }
}