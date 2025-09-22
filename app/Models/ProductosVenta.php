<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductosVenta extends Model
{
    use HasFactory;

    protected $table = 'productos_venta';

    protected $fillable = [
        'id_venta',
        'id_producto',
        'cantidad',
        'total',
    ];

    public $timestamps = false;

    // Producto asociado a la línea de venta
    public function PRODUCTO()
    {
        return $this->belongsTo(Productos::class, 'id_producto');
    }

    // Venta a la que pertenece esta línea
    public function VENTA()
    {
        return $this->belongsTo(Ventas::class, 'id_venta');
    }

    // Tipos fuertes para evitar sorpresas
    protected $casts = [
        'id_venta'    => 'integer',
        'id_producto' => 'integer',
        'cantidad'    => 'integer',
        'total'       => 'float',
    ];
}
