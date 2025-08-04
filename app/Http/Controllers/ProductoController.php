<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-producto|crear-producto|editar-producto|borrar-producto')->only('index');
        $this->middleware('permission:crear-producto', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-producto', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-producto', ['only' => ['destroy']]);
    }

    public function subir($id)
    {
        $producto = Producto::findOrFail($id);
        return view('productos.subir', compact('producto'));
    }

    public function guardarDocumento(Request $request, $id)
    {
        $request->validate([
            'documento' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'destinatario' => 'required',
            'fecha_limite' => 'required|date',
        ]);

        $producto = Producto::findOrFail($id);

        if ($request->hasFile('documento')) {
            $rutaDocumento = $request->file('documento')->store('documentos', 'public');
            $producto->documento = $rutaDocumento;
            $producto->destinatario = $request->destinatario;
            $producto->fecha_limite = $request->fecha_limite;
            $producto->save();
        }

        return redirect()->route('productos.index')->with('success', 'Documento subido y asignado con éxito.');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $productos = Producto::paginate(10); // Paginación para mostrar 10 documentos por página
        return view('productos.index', compact('productos'));
    }

    public function responder($id)
    {
        $producto = Producto::findOrFail($id);
        return view('productos.responder', compact('producto'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('productos.crear');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required',
            'name_producto' => 'required',
            'detalles' => 'required',
            'fecha_limite' => 'required|date',
            'destinatario' => 'required',
            'documento' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Guardar el archivo
        $rutaDocumento = $request->file('documento')->store('documentos', 'public');

        // Crear documento
        $documento = Producto::create([
            'categoria' => $request->categoria,
            'name_producto' => $request->name_producto,
            'detalles' => $request->detalles,
            'fecha_limite' => $request->fecha_limite,
            'destinatario' => $request->destinatario,
            'documento' => $rutaDocumento,
            'estado' => 'Pendiente',
        ]);

        // Redirigir a la lista
        return redirect()->route('productos.index')->with('success', 'Documento registrado con éxito.');
    }

    


    public function transferir(Request $request, $id)
    {
        $request->validate([
            'destinatario' => 'required',
            'observaciones' => 'nullable|string',
        ]);

        $producto = Producto::findOrFail($id);

        // Actualizar el destinatario y el estado
        $producto->update([
            'destinatario' => $request->destinatario,
            'estado' => 'En Proceso',
        ]);

        // Guardar seguimiento
        $producto->seguimientos()->create([
            'enviado_por' => auth()->id(),
            'recibido_por' => $request->destinatario,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('productos.index')->with('success', 'Documento transferido con éxito.');
    }

    public function guardarRespuesta(Request $request, $id)
    {
        $request->validate([
            'detalles' => 'required',
            'documento' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'fecha_limite' => 'required|date',
        ]);

        // Documento original
        $producto = Producto::findOrFail($id);

        // Guardar nuevo documento como respuesta
        $rutaDocumento = $request->file('documento')->store('documentos', 'public');

        $respuesta = Producto::create([
            'categoria' => $producto->categoria,
            'name_producto' => 'Respuesta: ' . $producto->name_producto,
            'detalles' => $request->detalles,
            'documento' => $rutaDocumento,
            'fecha_limite' => $request->fecha_limite,
            'estado' => 'Respondido',
            'destinatario' => $producto->destinatario,
            'respuesta_id' => $producto->id,
        ]);

        // Actualizar estado del documento original
        $producto->update(['estado' => 'Respondido']);

        return redirect()->route('productos.index')->with('success', 'Respuesta registrada con éxito.');
    }

    /**
     * Display the specified product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $producto = Producto::with('seguimientos')->findOrFail($id);
        return view('productos.ver', compact('producto'));
    }

    /**
     * Show the form for editing the specified product.
     *
     * @param  Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function edit(Producto $producto)
    {
        return view('productos.editar', compact('producto'));
    }

    /**
     * Update the specified product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'categoria' => 'required',
            'name_producto' => 'required',
            'detalles' => 'required',
            'fecha_limite' => 'required|date',
            'documento' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('documento')) {
            $documento = $request->file('documento')->store('documentos', 'public');
            $producto->documento = $documento;
        }

        $producto->update($request->except('documento'));

        return redirect()->route('productos.index');
    }


    /**
     * Remove the specified product from storage.
     *
     * @param  Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index');
    }

    /**
     * Track the product's progression through users.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function track($id, Request $request)
    {
        $producto = Producto::findOrFail($id);
        $producto->seguimientos()->create(['usuario' => $request->usuario]);

        return redirect()->route('productos.show', $id);
    }

    /**
     * Show notifications for approaching or overdue deadlines.
     *
     * @return \Illuminate\Http\Response
     */
    public function notifications()
    {
        $productos = Producto::all()->map(function ($producto) {
            $dias_restantes = now()->diffInDays($producto->fecha_limite, false);
            if ($dias_restantes <= 5 && $dias_restantes > 0) {
                $producto->estado = 'amarillo';
            } elseif ($dias_restantes <= 0) {
                $producto->estado = 'rojo';
            } else {
                $producto->estado = 'verde';
            }
            return $producto;
        });

        return view('productos.notificaciones', compact('productos'));
    }
}
