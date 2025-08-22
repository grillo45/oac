<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comunicacion extends Model
{
    use HasFactory;

    /**
     * Especifica el nombre de la tabla en la base de datos.
     * Laravel por defecto buscaría 'comunicacions', pero tu tabla es 'comunicaciones'.
     *
     * @var string
     */
    protected $table = 'comunicaciones';

    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'fecha_emision',
        'asunto',
        'contenido',
        'persona_id',             // Mantener si aún se usa para otros tipos de comunicación (ej. notas de entrega)
        'dependencia_id',         // ¡Añadido: Para la relación con el modelo Dependencia!
        'beneficio_id',
        'fecha_efectiva_beneficio', // Mantener si la columna existe en la DB para otros tipos de comunicación
        'cantidad_entregada',
        'firmante',
        'destinatario',
        'estado_documento',
    ];

    /**
     * Los atributos que deben ser casteados a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_efectiva_beneficio' => 'date', // Mantener si la columna existe en la DB
    ];

    // Relaciones Eloquent

    /**
     * Obtiene la persona asociada con la comunicación.
     */
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    /**
     * Obtiene el beneficio asociado con la comunicación.
     */
    public function beneficio()
    {
        return $this->belongsTo(Beneficio::class);
    }

    /**
     * Obtiene la dependencia asociada con la comunicación (para notas de retiro).
     * ¡Esta es la nueva relación!
     */
    public function dependencia()
    {
        return $this->belongsTo(Dependencia::class);
    }
}