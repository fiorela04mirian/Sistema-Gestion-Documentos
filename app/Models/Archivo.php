<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    use HasFactory;

    protected $fillable = ['carpeta_id', 'nombre', 'ruta', 'descripcion'];

    public function carpeta()
    {
        return $this->belongsTo(Carpeta::class);
    }
}
