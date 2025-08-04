<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carpeta;
use App\Models\Archivo;

class CarpetaController extends Controller
{
    public function index()
    {
        $carpetas = Carpeta::all();
        return view('carpetas.index', compact('carpetas'));
    }

    public function create()
    {
        return view('carpetas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        Carpeta::create($request->all());
        return redirect()->route('carpetas.index')->with('success', 'Carpeta creada con éxito.');
    }
    public function edit($id)
    {
        $carpeta = Carpeta::findOrFail($id); // Busca la carpeta por ID
        return view('carpetas.edit', compact('carpeta')); // Devuelve la vista con la carpeta
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $carpeta = Carpeta::findOrFail($id);
        $carpeta->update($request->all());

        return redirect()->route('carpetas.index')->with('success', 'Carpeta actualizada con éxito.');
    }
    public function show($id)
    {
        // Buscar la carpeta
        $carpeta = Carpeta::findOrFail($id);

        // Obtener los archivos asociados a la carpeta
        $archivos = Archivo::where('carpeta_id', $id)->get();

        // Pasar a la vista
        return view('carpetas.show', compact('carpeta', 'archivos'));
    }

}
