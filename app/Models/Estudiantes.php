<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiantes extends Model
{
    // Clase estudiante: 
    use HasFactory; 

    protected $table = 'estudiantes';
    protected $fillable = ['Nombre', 'Correo', 'Telefono', 'Idioma(s)'];
}
