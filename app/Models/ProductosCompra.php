<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductosCompra extends Model
{
    use HasFactory;

    protected $table = 'productos_compra';

    protected $fillable = [
        'id_compra',
        'id_producto',
        'cantidad',
        'estado',
    ];

    public $timestamps = false;

    public function PRODUCTO()
    {
        return $this->belongsTo(Productos::class, 'id_producto');
    }
}
