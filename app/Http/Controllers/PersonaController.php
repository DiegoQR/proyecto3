<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('persona.index', [
            'personas' => $personas
        ]);
    }

    public function show($id)
    {
        $persona = Persona::findOrFail($id);
        return view('persona.show', $persona);
    }

    public function create()
    {
        return view('persona.create');
    }

    public function edit($id)
    {
        $persona = Persona::findOrFail($id);
        return view('persona.edit', $persona);
    }

    public function save(Request $request)
    {
        $request->validate([
            'dni' => 'required',
            'paterno' => 'required',
            'materno' => 'required',
            'nombre' => 'required',
            'nombre_corto' => 'required',
            'fecha_nacimiento' => 'required|date',
            'direccion' => 'required',
            'telefono_fijo' => 'required',
            'zona' => 'required',
            'email' => 'required|email',
        ]);
        Persona::create($request->all());
        return redirect()->route('personas.index')->with('success', 'Registro creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $persona = Persona::findOrFail($id);
        $request->validate([
            'dni' => 'required',
            'paterno' => 'required',
            'materno' => 'required',
            'nombre' => 'required',
            'nombre_corto' => 'required',
            'fecha_nacimiento' => 'required|date',
            'direccion' => 'required',
            'telefono_fijo' => 'required',
            'zona' => 'required',
            'email' => 'required|email',
        ]);
        $persona->update($request->all());
        return redirect()->route('personas.index')->with('success', 'Registro actualizado exitosamente');
    }

    public function destroy($id)
    {
        $persona = Persona::findOrFail($id);
        $persona->delete();
        return redirect()->route('personas.index')->with('success', 'Registro eliminado exitosamente');
    }
}
