<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    protected $table = 'alrt_rep';
    protected $primaryKey = 'rep_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'usu_id',
        'ubi_id',
        'rep_tip',
        'rep_desc',
        'rep_img',
        'rep_estado',
        'rep_prior',
        'rep_fecfin'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usu_id', 'usu_id');
    }

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'ubi_id', 'ubi_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleReporte::class, 'rep_id', 'rep_id');
    }
}
