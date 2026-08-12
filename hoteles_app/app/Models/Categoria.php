<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'codigo',
        'iva',
        'descripcion',
    ];

    public function hoteles()
    {
        return $this->hasMany(Hotel::class, 'categoria_id');
    }
}
