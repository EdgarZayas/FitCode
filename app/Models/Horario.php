<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $fillable = [
        'dia',
        'hora_apertura',
        'hora_cierre',
        'cerrado',
        'especial',
        'resaltado',
    ];
}
