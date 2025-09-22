<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Proveedor extends Authenticatable
{
    use Notifiable;

    protected $table = 'proveedores';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'documento',
        'nombre',
        'logo',
        'RFC',
        'CURP',
        'direccion_fiscal',
        'Email',
        'telefono',
        'password',
        'estatus',
        'constancia_pdf',
        'comprobante_pdf',
        'identificacion_pdf',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Genera automáticamente el documento si no se establece.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($proveedor) {
            if (empty($proveedor->documento)) {
                $proveedor->documento = 'PRV-' . Str::upper(Str::random(10));
            }
        });
    }

    /** =====================
     *  ACCESSORS / MUTATORS
     * ===================== */

    // RFC → accesible como $proveedor->rfc
    public function getRfcAttribute()
    {
        return $this->attributes['RFC'] ?? null;
    }

    public function setRfcAttribute($value)
    {
        $this->attributes['RFC'] = strtoupper(trim($value));
    }

    // Email → accesible como $proveedor->email
    public function getEmailAttribute()
    {
        return $this->attributes['Email'] ?? null;
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['Email'] = $value ? mb_strtolower(trim($value), 'UTF-8') : $value;
    }

    // Password → siempre encriptado
    public function setPasswordAttribute($value)
    {
        if (!$value) {
            $this->attributes['password'] = $value;
            return;
        }

        $info = password_get_info($value);
        $this->attributes['password'] = (($info['algo'] ?? 0) === 0)
            ? bcrypt($value)
            : $value;
    }

    // Relación con ventas
    public function ventas()
    {
        return $this->hasMany(Ventas::class, 'id_proveedor');
    }
}
