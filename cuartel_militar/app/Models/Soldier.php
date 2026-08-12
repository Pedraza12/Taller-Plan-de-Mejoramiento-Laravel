<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldier extends Model
{
    use HasFactory;

    protected $table = 'soldiers';

    protected $fillable = [
        'nombre',
        'apellido',
        'grado',
        'armyCorp_id',
        'quarter_id',
        'company_id',
    ];

    public function armyCorp()
    {
        return $this->belongsTo(ArmyCorp::class, 'armyCorp_id');
    }

    public function quarter()
    {
        return $this->belongsTo(Quarter::class, 'quarter_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'soldier_services', 'soldier_id', 'service_id')
            ->withTimestamps();
    }

    public function scopeConServicios(Builder $query)
    {
        return $query->with('services');
    }

    public function scopeConEntidades(Builder $query)
    {
        return $query->with(['armyCorp', 'quarter', 'company']);
    }
}
