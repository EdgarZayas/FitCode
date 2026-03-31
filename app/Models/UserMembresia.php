<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Membresia;

class UserMembresia extends Model
{
    protected $fillable = [
        'user_id',
        'membresia_id',
        'estado',
        'fecha_inicio',
        'fecha_fin',
    ];
    
    protected $casts = [
    'fecha_inicio' => 'datetime',
    'fecha_fin' => 'datetime',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function membresia()
    {
        return $this->belongsTo(Membresia::class);
    }
}