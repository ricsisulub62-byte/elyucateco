<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'productos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'precio',
        'existencia',
        'categoria',
        'Idimagen',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'creado_en'      => 'datetime:d-m-Y',
            'actualizado_en' => 'datetime:d-m-Y',
            'precio'         => 'decimal:2',
            'activo'         => 'boolean',
        ];
    }

    public function image()
    {
        return $this->belongsTo(Image::class, 'Idimagen', 'Id');
    }
}