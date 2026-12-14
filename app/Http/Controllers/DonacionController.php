<?php

namespace App\Http\Controllers;

use App\Models\Donacion;
use Illuminate\Http\Request;

class DonacionController extends Controller
{
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'donante_nombre' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:20',
            'categoria' => 'required|in:Ropa,Juguetes,Despensa,Otros',
            'descripcion' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
        ]);

        Donacion::create($datos);

        return redirect()->route('donar')->with('mensaje', '¡Gracias! Tu donación quedó registrada.');
    }

    public function actualizar(Request $request, $id)
    {
        if (!session('es_organizador')) {
            return redirect()->route('organizador.login');
        }

        $donacion = Donacion::findOrFail($id);
        $donacion->estado = $request->input('estado', 'Pendiente');
        $donacion->familia_id = $request->input('familia_id') ?: null;
        $donacion->save();

        return back()->with('mensaje', 'Donación actualizada.');
    }
}
