<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagosTienda extends Model
{
    use HasFactory;

    protected $table = 'pagos_tienda';

    // Campos asignables
    protected $fillable = [
        'id_venta',
        'id_producto',
        'descripcion',
        'total',
    ];

    // Desactiva timestamps (si tu tabla no tiene created_at / updated_at)
    public $timestamps = false;

    // 🚀 Relación con el modelo Producto
    public function producto()
    {
        return $this->belongsTo(Productos::class, 'id_producto', 'id');
    }

    // 🚀 Relación con el modelo Venta (opcional, pero útil)
    public function venta()
    {
        return $this->belongsTo(Ventas::class, 'id_venta', 'id');
    }
}
