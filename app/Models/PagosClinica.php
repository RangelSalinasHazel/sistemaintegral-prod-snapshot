<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagosClinica extends Model
{
    use HasFactory;

    protected $table = 'pagos_clinica';

    protected $fillable = [
        'id_venta',
        'id_mascota',
        'descripcion',
        'total',
    ];

    public $timestamps = false;

    public function MASCOTA()
    {
        return $this->belongsTo(Mascotas::class, 'id_mascota');
    }
}
