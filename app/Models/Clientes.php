<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Clientes extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'clientes';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'documento',
        'email',
        'telefono',
        'direccion',
        'CURP',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        //  'email_verified_at' => 'datetime',
    ];

    
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = $value ? mb_strtolower(trim($value), 'UTF-8') : $value;
    }

    
    public function setPasswordAttribute($value)
    {
        if (!$value) {
            $this->attributes['password'] = $value;
            return;
        }

        $info = password_get_info($value); 
                if (($info['algo'] ?? 0) === 0) {
            $this->attributes['password'] = bcrypt($value);
        } else {
            $this->attributes['password'] = $value;
        }
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cliente) {
            if (empty($cliente->documento)) {
                $cliente->documento = strtoupper(Str::random(10));
            }
        });
    }
}
