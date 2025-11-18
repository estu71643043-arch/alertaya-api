<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'alrt_usu';
    protected $primaryKey = 'usu_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'usu_dni',
        'usu_nomb',
        'usu_ape',
        'usu_correo',
        'usu_celu',
        'usu_contrasenia'
    ];

    public function reportes()
    {
        return $this->hasMany(Reporte::class, 'usu_id', 'usu_id');
    }
}
