<?php

// app/Models/Libro.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $fillable = ['titulo', 'isbn', 'paginas'];

    public function autors()
    {
        return $this->belongsToMany(Autor::class, 'autor_libro');
    }
}
