<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aula; // <- esta línea es la que falta

class Equipo extends Model
{
    protected $fillable = [
        'nombre',
        'numero_serie',
        'descripcion',
        'imagen_ruta',
        'aula_id',
    ];

    // PARTE 3: un equipo pertenece a un aula
    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }
}