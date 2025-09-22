<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    use HasFactory;

protected $table = "productos";

protected $fillable = [
    'nombre',
    'id_categoria',
    'imagen',
    'codigo',
    'stock',
    'descripcion',
    'precio_compra',
    'precio_venta',
    'estado'

];

public $timestamps = false;

}
