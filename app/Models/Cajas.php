<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Cajas extends Model
{
    use HasFactory;

    protected $table = 'cajas';
    public $timestamps = false;

    protected $fillable = [
        'fecha',
        'saldo_inicial',
        'ingresos',
        'egresos',
        'estado',
    ];

    /**
     * Casts para trabajar con tipos correctos
     */
    protected $casts = [
        'fecha'         => 'datetime',   // ✅ ahora maneja fecha y hora completas
        'saldo_inicial' => 'float',
        'ingresos'      => 'float',
        'egresos'       => 'float',
    ];

    /**
     * Accesor para formatear fecha legible
     */
    public function getFechaFormattedAttribute(): string
    {
        return $this->fecha instanceof Carbon
            ? $this->fecha->format('d/m/Y H:i') // muestra hora
            : (string) $this->fecha;
    }
}
