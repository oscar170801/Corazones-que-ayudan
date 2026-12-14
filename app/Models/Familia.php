<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Familia extends Model
{
    protected $table = 'familias';

    protected $fillable = [
        'nombre',
        'telefono',
        'direccion',
        'integrantes',
        'notas',
    ];

    public function donaciones()
    {
        return $this->hasMany(Donacion::class, 'familia_id');
    }
}
