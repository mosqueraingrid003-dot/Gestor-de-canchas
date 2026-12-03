<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    protected $table = 'canchas';

    protected $fillable = ['nombre', 'tipo', 'precio_hora', 'estado'];

    protected $casts = [
        'estado' => 'boolean',
        'precio_hora' => 'decimal:2',
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}