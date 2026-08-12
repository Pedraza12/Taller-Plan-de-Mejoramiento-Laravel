<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'actividad_servicio',
    ];

    public function soldiers()
    {
        return $this->belongsToMany(Soldier::class, 'soldier_services', 'service_id', 'soldier_id')
            ->withTimestamps();
    }
}
