<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etiqueta extends Model
{
    protected $fillable = ['nombre'];

    public function tareas()
    {
        return $this->belongsToMany(Tarea::class, 'etiqueta_tarea');
    }
}