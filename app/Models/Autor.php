<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $fillable = [
        'nombre_real',
        'nombre_pluma',
        'email',
        'pais',
        'fecha_registro',
        'editorial_id'
    ];

    // Relación con Editorial
    public function editorial()
    {
        return $this->belongsTo(Editorial::class);
    }

    // Relación muchos a muchos con Libros
    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'autor_libro');
    }
}
