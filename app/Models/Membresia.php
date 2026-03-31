<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    use HasFactory;

protected $fillable = [
        'nombre',
        'duracion_dias',
        'precio',
    ];
public function usuarios()
    {
        return $this->hasMany(UserMembresia::class);
    }
}
