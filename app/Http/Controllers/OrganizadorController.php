<?php

namespace App\Http\Controllers;

use App\Models\Donacion;
use App\Models\Familia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizadorController extends Controller
{
    // ---------- Acceso ----------
    public function formularioLogin()
    {
        return view('organizador.login');
    }

    public function login(Request $request)
    {
        $request->validate(['clave' => 'required|string']);

        if (hash_equals((string) config('donaton.clave_organizador'), (string) $request->clave)) {
            $request->session()->regenerate();
            $request->session()->put('es_organizador', true);

            return redirect()->route('organizador.panel');
        }

        return back()->withErrors(['clave' => 'Clave incorrecta.']);
    }

    public function salir(Request $request)
    {
        $request->session()->forget('es_organizador');

        return redirect()->route('inicio');
    }

    // ---------- Donaciones ----------
    public function panel(Request $request)
    {
        $consulta = Donacion::with('familia')->latest();

        if ($request->filled('categoria') && in_array($request->categoria, Donacion::CATEGORIAS)) {
            $consulta->where('categoria', $request->categoria);
        }

        return view('organizador.panel', [
            'donaciones' => $consulta->get(),
            'familias'   => Familia::orderBy('nombre')->get(),
            'categorias' => Donacion::CATEGORIAS,
            'estados'    => Donacion::ESTADOS,
            'filtro'     => $request->categoria,
        ]);
    }

    public function actualizarDonacion(Request $request, Donacion $donacion)
    {
        $datos = $request->validate([
            'estado'     => ['required', Rule::in(Donacion::ESTADOS)],
            'familia_id' => 'nullable|exists:familias,id',
        ]);

        if (in_array($datos['estado'], ['asignada', 'entregada']) && empty($datos['familia_id'])) {
            return back()->withErrors(['familia_id' => 'Elige una familia para marcar la donación como asignada o entregada.']);
        }

        $donacion->update($datos);

        return back()->with('ok', 'Donación actualizada.');
    }

    // ---------- Familias ----------
    public function familias()
    {
        return view('organizador.familias', ['familias' => Familia::orderBy('nombre')->get()]);
    }

    public function guardarFamilia(Request $request)
    {
        $datos = $request->validate([
            'nombre'      => 'required|string|max:255',
            'telefono'    => 'nullable|string|max:30',
            'direccion'   => 'nullable|string|max:255',
            'integrantes' => 'required|integer|min:1|max:50',
            'notas'       => 'nullable|string|max:1000',
        ]);

        Familia::create($datos);

        return back()->with('ok', 'Familia registrada.');
    }

    public function eliminarFamilia(Familia $familia)
    {
        $familia->delete();

        return back()->with('ok', 'Familia eliminada.');
    }
}
