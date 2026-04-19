<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    // Campos que se pueden asignar masivamente
    protected $fillable = ['nombre', 'descripcion'];

    // Relación: una carrera tiene muchos estudiantes
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class);
    }
}