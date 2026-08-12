<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coche extends Model
{
    use HasFactory;

    protected $table = 'coches';

    protected $fillable = [
        'matricula',
        'marca',
        'modelo',
        'color',
        'precio',
        'cliente_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function revisiones()
    {
        return $this->hasMany(Revision::class, 'coche_id');
    }

    public function scopeJoinRevisiones(Builder $query)
    {
        return $query->join('revisiones', 'revisiones.coche_id', '=', 'coches.id')
            ->select('coches.*', 'revisiones.codigo', 'revisiones.filtro', 'revisiones.aceite', 'revisiones.frenos');
    }
}
