<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'category',
        'idimagen',
        'is_active'
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime:d-m-Y',
            'price' => 'decimal:2',
            'is_active' => 'boolean'
        ];
    }

    public function imagen()
{
    return $this->belongsTo(Imagen::class, 'Idimagen', 'Id');
}
}