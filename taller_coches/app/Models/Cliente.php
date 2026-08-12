<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nif',
        'nombre',
        'direccion',
        'ciudad',
        'tfno',
    ];

    public function coches()
    {
        return $this->hasMany(Coche::class, 'cliente_id');
    }

    public function scopeConCochesYRevisiones(Builder $query)
    {
        return $query->with('coches.revisiones');
    }
}
