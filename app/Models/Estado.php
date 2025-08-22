<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    use HasFactory;
    protected $table = 'estados';
    protected $primarykey = 'id';
    protected $fillable = [
        'estado',
        'iso_3166-2'
    ];
        
}
