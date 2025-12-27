<?php

// app/Models/Editorial.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Editorial extends Model
{
    protected $fillable = ['nombre'];

    public function autors()
    {
        return $this->hasMany(Autor::class);
    }
}
