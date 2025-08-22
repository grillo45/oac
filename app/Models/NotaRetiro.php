<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; // Asegúrate de importar Carbon si lo usas en el modelo

class NotaRetiro extends Model
{
    use HasFactory;

    // Asegúrate de que esta tabla coincide con tu base de datos
    // Si tu tabla se llama 'notas_retiro', no necesitas esta línea
    // protected $table = 'notas_retiro';

    // Define los atributos que se pueden asignar masivamente
    protected $fillable = [
        'persona_id', // Asumiendo que hay una clave foránea para Persona
        'beneficio_id', // Asumiendo que hay una clave foránea para Beneficio
        'fecha_emision',
        'contenido', // Usado para 'observaciones_adicionales' en el formulario
        'cantidad_entregada', // ¡Añadido! Necesario para el PDF y el formulario
        'firmante',           // ¡Añadido! Necesario para el PDF y el formulario
        'motivo_retiro',      // ¡Añadido! Si lo vas a guardar en la DB y usar en el PDF
    ];

    // Define los atributos que deben ser convertidos a tipos nativos
    protected $casts = [
        'fecha_emision' => 'date', // Convierte la columna a un objeto Carbon
        // 'fecha_efectiva_beneficio' => 'date', // Si tuvieras este campo y fuera una fecha
    ];

    // Define la relación con el modelo Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // Define la relación con el modelo Beneficio
    public function beneficio()
    {
        return $this->belongsTo(Beneficio::class);
    }

    // Si necesitas acceder a 'cargo' y 'dependencia' en la persona que retira,
    // esos campos deben existir en tu modelo Persona.
    // Por ejemplo, en App\Models\Persona.php, deberías tener:
    // protected $fillable = [..., 'cargo', 'dependencia', ...];
}