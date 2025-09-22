<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ventas extends Model
{
    use HasFactory;

    protected $table = 'ventas';
    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'id_proveedor',
        'fecha',
        'subtotal',
        'impuestos',
        'total',
        'moneda',
        'estado',
        'mp_preference_id',
        'mp_payment_id',
        'mp_status_detail',
        'mp_paid_at',
    ];

    protected $casts = [
        'fecha'      => 'datetime',
        'subtotal'   => 'float',
        'impuestos'  => 'float',
        'total'      => 'float',
        'mp_paid_at' => 'datetime',
    ];

    protected $attributes = [
        'estado' => 'Creada', // Estado inicial más genérico
    ];

    // ---------- Relaciones ----------

    /** Cliente asociado (cuando aplica) */
    public function cliente()
    {
        return $this->belongsTo(Clientes::class, 'id_cliente');
    }

    /** Proveedor asociado (cuando aplica) */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor');
    }

    /** Detalle (líneas) de la venta */
    public function productosVenta()
    {
        return $this->hasMany(ProductosVenta::class, 'id_venta');
    }

    /** Pagos registrados a la venta */
    public function pagosTienda()
    {
        return $this->hasMany(PagosTienda::class, 'id_venta');
    }

    // ---------- Scopes útiles ----------

    /** Ventas finalizadas o pagadas */
    public function scopeFinalizadas($query)
    {
        return $query->whereIn('estado', ['Finalizada', 'pagada']);
    }

    /** Ventas pendientes */
    public function scopePendientes($query)
    {
        return $query->whereIn('estado', ['pending', 'Finalizada (pendiente de pago)']);
    }
}
