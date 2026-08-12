<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArmyCorp extends Model
{
    use HasFactory;

    protected $table = 'army_corps';

    protected $fillable = [
        'denominacion',
    ];

    public function soldiers()
    {
        return $this->hasMany(Soldier::class, 'armyCorp_id');
    }
}
