<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    protected $table = 'image'; // Coincide con la columna 'Id' de tu tabla de imágenes[cite: 5]

    protected $fillable = [
        'Nombre',
        'Descripcion',
        'Ruta',
    ];
}