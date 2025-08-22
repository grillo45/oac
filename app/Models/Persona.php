<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;
    protected $table = 'personas';
    protected $primaryKey = 'id'; // Corregido a primaryKey (camelCase)
    protected $fillable = [
        'nacionalidad',
        'cedula',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'consejo_comunal',
        'clap',
        'estado',
        'municipio',
        'parroquia',
        'carga_adultos',
        'carga_menores',
        'direccion',
        'telefono',
        'cargo',      // ¡Añadido! Necesario para el PDF
        'dependencia' // ¡Añadido! Necesario para el PDF
    ];
}