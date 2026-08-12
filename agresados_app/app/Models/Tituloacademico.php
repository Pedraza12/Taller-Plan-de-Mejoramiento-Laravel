<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tituloacademico extends Model
{
    use HasFactory;

    protected $table='tituloacademicos';
    protected $fillable = [
        'nombretitulo',
    ];

    public function egresados(){
        return $this->belongsToMany(Egresado::class, 'tituloacademicoegresados', 'tituloacademico_id', 'egresado_id');
    }
}
