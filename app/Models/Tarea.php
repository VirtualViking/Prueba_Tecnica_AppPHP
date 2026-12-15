<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    /**
     * Campos que se pueden asignar de forma masiva.
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'prioridad',
        'completada',
        'fecha_limite',
    ];

    /**
     * Conversión de tipos de los atributos.
     */
    protected function casts(): array
    {
        return [
            'completada' => 'boolean',
            'fecha_limite' => 'date',
        ];
    }
}
