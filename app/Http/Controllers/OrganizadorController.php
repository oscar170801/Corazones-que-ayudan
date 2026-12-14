<?php

namespace App\Http\Controllers;

use App\Models\Donacion;
use App\Models\Familia;
use Illuminate\Http\Request;

class OrganizadorController extends Controller
{
    public function loginForm()
    {
        if (session('es_organizador')) {
            return redirect()->route('organizador.panel');
        }

        return view('organizador.login');
    }

    public function entrar(Request $request)
    {
        // clave sencilla para organizadores de la iglesia
        if ($request->input('clave') === 'navidad2026') {
            session(['es_organizador' => true]);
            return redirect()->route('organizador.panel');
        }

        return back()->with('error', 'Clave incorrecta. Intenta de nuevo.');
    }

    public function salir()
    {
        session()->forget('es_organizador');
        return redirect()->route('inicio');
    }

    public function panel(Request $request)
    {
        if (!session('es_organizador')) {
            return redirect()->route('organizador.login');
        }

        $categoria = $request->query('categoria');
        $consulta = Donacion::with('familia')->latest();

        if ($categoria && $categoria !== 'Todas') {
            $consulta->where('categoria', $categoria);
        }

        $donaciones = $consulta->get();
        $familias = Familia::orderBy('nombre')->get();

        return view('organizador.panel', compact('donaciones', 'familias', 'categoria'));
    }

    public function familias()
    {
        if (!session('es_organizador')) {
            return redirect()->route('organizador.login');
        }

        $familias = Familia::latest()->get();
        return view('organizador.familias', compact('familias'));
    }

    public function guardarFamilia(Request $request)
    {
        if (!session('es_organizador')) {
            return redirect()->route('organizador.login');
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'required|string|max:200',
            'integrantes' => 'required|integer|min:1',
            'notas' => 'nullable|string',
        ]);

        Familia::create($datos);

        return back()->with('mensaje', 'Familia registrada correctamente.');
    }
}
