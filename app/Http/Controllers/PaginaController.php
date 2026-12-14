<?php

namespace App\Http\Controllers;

use App\Models\Donacion;
use App\Models\Familia;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function donar()
    {
        return view('donar');
    }

    public function impacto()
    {
        $totalRegistradas = Donacion::count();
        $totalEntregadas = Donacion::where('estado', 'Entregada')->count();
        $familiasApoyadas = Familia::count();

        $categorias = ['Ropa', 'Juguetes', 'Despensa', 'Otros'];
        $porCategoria = [];

        foreach ($categorias as $cat) {
            $porCategoria[$cat] = Donacion::where('categoria', $cat)->sum('cantidad');
        }

        return view('impacto', compact(
            'totalRegistradas',
            'totalEntregadas',
            'familiasApoyadas',
            'porCategoria'
        ));
    }
}
