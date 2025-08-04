<?php

namespace App\Http\Controllers;
use App\Models\Carpeta; 
use Illuminate\Http\Request;
use App\Models\Archivo;

use Illuminate\Support\Facades\Storage; 
class ArchivoController extends Controller
{
    public function index()
    {
        $archivos = Archivo::all();
        return view('archivos.index', compact('archivos'));
    }

    public function create()
    {
        // Obtener todas las carpetas para el formulario
        $carpetas = Carpeta::all();

        // Enviar las carpetas a la vista
        return view('archivos.create', compact('carpetas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'descripcion' => 'nullable|string',
            'carpeta_id' => 'required|exists:carpetas,id', // Validar carpeta existente
        ]);

        // Guardar el archivo en storage
        $ruta = $request->file('archivo')->store('archivos', 'public');

        // Crear el archivo en la base de datos
        Archivo::create([
            'nombre' => $request->file('archivo')->getClientOriginalName(),
            'ruta' => $ruta,
            'descripcion' => $request->descripcion,
            'carpeta_id' => $request->carpeta_id, // Asociar con carpeta seleccionada
        ]);

        // Redireccionar de vuelta
        return redirect()->route('carpetas.show', $request->carpeta_id)->with('success', 'Archivo subido con éxito.');
    }
    public function destroy($id)
    {
        // Buscar el archivo por ID
        $archivo = Archivo::findOrFail($id);

        // Eliminar el archivo físico del almacenamiento
        if (Storage::exists('public/' . $archivo->ruta)) {
            Storage::delete('public/' . $archivo->ruta);
        }

        // Eliminar el registro de la base de datos
        $archivo->delete();

        // Redireccionar a la lista con un mensaje de éxito
        return redirect()->route('archivos.index')->with('success', 'Archivo eliminado correctamente.');
    }
}
