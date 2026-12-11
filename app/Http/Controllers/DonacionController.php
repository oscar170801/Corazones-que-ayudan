<?php

namespace App\Http\Controllers;

use App\Models\Donacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DonacionController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function formulario()
    {
        return view('donar', ['categorias' => Donacion::CATEGORIAS]);
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'donante_nombre'   => 'required|string|max:255',
            'donante_telefono' => 'nullable|string|max:30',
            'categoria'        => ['required', Rule::in(Donacion::CATEGORIAS)],
            'descripcion'      => 'required|string|max:255',
            'cantidad'         => 'required|integer|min:1|max:10000',
        ]);

        Donacion::create($datos);

        return redirect()->route('donar')->with('ok', '¡Gracias! Tu donación fue registrada.');
    }

    public function impacto()
    {
        $porCategoria = [];
        foreach (Donacion::CATEGORIAS as $categoria) {
            $porCategoria[$categoria] = (int) Donacion::where('categoria', $categoria)->sum('cantidad');
        }

        return view('impacto', [
            'totalDonaciones'  => Donacion::count(),
            'totalEntregadas'  => Donacion::where('estado', 'entregada')->count(),
            'familiasAyudadas' => Donacion::where('estado', 'entregada')->whereNotNull('familia_id')->distinct()->count('familia_id'),
            'porCategoria'     => $porCategoria,
        ]);
    }
}
