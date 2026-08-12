<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Egresado extends Model
{
    use HasFactory;

    protected $table =  'egresados';
    protected $fillable = [
        'nombre',
        'fechanacimiento',
        'correo',
        'telefono',
        'direccion',
        'nombreLK',
        'nombreFB',
        'linkFB',
        'twitter',
        'fechafinpregrado',
        'modalidadgrado',
        'ciudad_id',
    ];

    public function areaconocimientos()
    {
        return $this->belongsToMany(Areaconocimiento::class, 'areaconocimientoegresados', 'egresado_id', 'areaconocimiento_id');
    }

    public function empresas()
    {
        return $this->belongsToMany(Empresa::class, 'empresaegresados', 'egresado_id', 'empresa_id')
            ->withpivot('esactual','areaempresa')
            ->withTimestamps();
    }

    public function tituloacademicos()
    {
        return $this->belongsToMany(Tituloacademico::class, 'tituloacademicoegresados', 'egresado_id', 'tituloacademico_id');
    }
    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'ciudad_id');
    }


    public function scopeConTitulos(Builder $query){
        return $query->with('tituloacademicos');
    }
    public function scopeInfoEgresados(Builder $query)
    {
        return $query->with('ciudad.departamento.pais');
    }
    public function scopeTrabajo(Builder $query)
    {
        return $query->with('empresas');
    }
}
