<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Texto extends Model
{
    use HasFactory;

    protected $table = 'textos';

    protected $fillable = [
        'clave',
        'seccion',
        'valor',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'created_at' => 'datetime:d-m-Y',
            'updated_at' => 'datetime:d-m-Y',
        ];
    }

    public function obtenerListado()
    {
        return self::orderBy('seccion')->orderBy('id')->get();
    }

    public function buscarId($id)
    {
        return self::find($id);
    }
}