<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quarter extends Model
{
    use HasFactory;

    protected $table = 'quarters';

    protected $fillable = [
        'nombre',
        'ubicacion',
    ];

    public function soldiers()
    {
        return $this->hasMany(Soldier::class, 'quarter_id');
    }
}
