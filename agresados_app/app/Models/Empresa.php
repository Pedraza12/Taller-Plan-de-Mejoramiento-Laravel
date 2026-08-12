<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table='empresas';
    protected $fillable = [
        'nombreempresa',
    ];

    public function egresados(){
        return $this->belongsToMany(Egresado::class, 'empresaegresados', 'empresa_id', 'egresado_id')
            ->withpivot('esactual','areaempresa')
            ->withTimestamps();
    }
}
