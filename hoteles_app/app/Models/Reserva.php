<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';

    protected $fillable = [
        'fecha_ini',
        'fecha_fin',
        'habitacion_id',
        'agencia_id',
        'particular_id',
    ];

    protected $casts = [
        'fecha_ini' => 'date',
        'fecha_fin' => 'date',
    ];

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }

    public function agencia()
    {
        return $this->belongsTo(Agencia::class, 'agencia_id');
    }

    public function particular()
    {
        return $this->belongsTo(Particular::class, 'particular_id');
    }

    public function scopePorAgencia(Builder $query)
    {
        return $query->with('agencia')->whereNotNull('agencia_id');
    }

    public function scopePorParticulares(Builder $query)
    {
        return $query->with('particular')->whereNull('agencia_id');
    }
}
