<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'alrt_admin';
    protected $primaryKey = 'admin_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'admin_nomb',
        'admin_correo',
        'admin_contrasenia'
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleReporte::class, 'admin_id', 'admin_id');
    }
}
