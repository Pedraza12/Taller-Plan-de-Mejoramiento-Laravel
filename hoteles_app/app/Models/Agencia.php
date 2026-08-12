<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agencia extends Model
{
    use HasFactory;

    protected $table = 'agencias';

    protected $fillable = [
        'codigo',
        'nombre',
        'tfno',
        'direccion',
        'nombre_persona',
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'agencia_id');
    }
}
