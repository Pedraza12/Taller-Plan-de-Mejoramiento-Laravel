<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hoteles';

    protected $fillable = [
        'nombre',
        'direccion',
        'tfno',
        'ano_construccion',
        'categoria_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class, 'hotel_id');
    }

    public function scopeConCategoria(Builder $query)
    {
        return $query->with('categoria');
    }
}
