<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reserva extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre_cliente',
        'apellido_cliente',
        'email',
        'telefono',
        'fecha_salida',
        'fecha_regreso',
        'cantidad_personas',
        'metodo_pago',
        'estado_reserva',
        'destino_id',
    ];

    public function destino()
    {
        return $this->belongsTo(Destino::class, 'destino_id');
    }
}