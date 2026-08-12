<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    use HasFactory;

    protected $table = 'revisiones';

    protected $fillable = [
        'codigo',
        'filtro',
        'aceite',
        'frenos',
        'coche_id',
    ];

    protected $casts = [
        'filtro' => 'boolean',
        'aceite' => 'boolean',
        'frenos' => 'boolean',
    ];

    public function coche()
    {
        return $this->belongsTo(Coche::class, 'coche_id');
    }
}
