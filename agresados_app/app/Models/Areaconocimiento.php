<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Areaconocimiento extends Model
{
    use HasFactory;

    protected $table = 'areaconocimientos';
    protected $fillable = [
        'nombrearea',
    ];


    public function egresados()
    {
        return $this->belongsToMany(Egresado::class, 'areaconocimientoegresados', 'areaconocimiento_id', 'egresado_id');
    }

}
