<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    protected $table = 'canchas';

    protected $fillable = [
        'nombre',
        'valor',
        'tipo',
        'estado',
    ];

    protected $casts = [
        "estado" => "boolean",
        'valor' => 'decimal:2',
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
