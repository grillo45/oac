<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficio_id',
        'cantidad_movida',
        'tipo_movimiento',
        'observaciones',
        'user_id',
    ];

    /**
     * Relación: Un movimiento de stock pertenece a un beneficio.
     */
    public function beneficio()
    {
        return $this->belongsTo(Beneficio::class);
    }

    /**
     * Relación: Un movimiento de stock puede ser realizado por un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}