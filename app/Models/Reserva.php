<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = ['cancha_id', 'cliente', 'telefono', 'fecha', 'hora', 'valor', 'estado'];

    protected $casts = [
        'fecha' => 'date',
        'valor' => 'decimal:2',
    ];

    public function cancha()
    {
        return $this->belongsTo(Cancha::class);
    }
}