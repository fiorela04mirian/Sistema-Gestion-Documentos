<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Agregar campos necesarios
    protected $fillable = [
        'categoria',         // Por ejemplo: Oficio, Memorándum, Informe
        'name_producto',     // Título del documento
        'detalles',          // Descripción del contenido
        'documento',         // Ruta del archivo
        'fecha_limite',      // Fecha límite para respuesta
        'estado',            // Estado actual
        'destinatario',      // Área o persona responsable
    ];
    

    /**
     * Relación con Seguimientos
     * Un producto puede tener múltiples seguimientos.
     */
    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class);
    }
    // Documento original
public function respuesta()
{
    return $this->belongsTo(Producto::class, 'respuesta_id');
}

// Documento respuesta
public function respuestas()
{
    return $this->hasMany(Producto::class, 'respuesta_id');
}

}
