<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    public const CATEGORIAS = ['ropa', 'juguetes', 'despensa', 'otros'];
    public const ESTADOS = ['pendiente', 'recibida', 'asignada', 'entregada'];

    protected $table = 'donaciones';

    protected $fillable = [
        'donante_nombre', 'donante_telefono', 'categoria',
        'descripcion', 'cantidad', 'estado', 'familia_id',
    ];

    public function familia()
    {
        return $this->belongsTo(Familia::class, 'familia_id');
    }
}
