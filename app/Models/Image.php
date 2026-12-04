<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'imagenes';

    protected $fillable = [
        'Nombre',
        'Descripcion',
        'Ruta',
    ];
}