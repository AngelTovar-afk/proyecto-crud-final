<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
  protected $fillable = [
    'titulo',
    'descripcion',
    'estado',
    'fecha_vencimiento'
  ];

  protected $casts = [
    'fecha_vencimiento' => 'date'
  ];
}
