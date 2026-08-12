<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Particular extends Model
{
    use HasFactory;

    protected $table = 'particulares';

    protected $fillable = [
        'codigo',
        'nombre',
        'direccion',
        'tfno',
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'particular_id');
    }
}
