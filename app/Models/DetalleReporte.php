<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleReporte extends Model
{
    protected $table = 'alrt_detrep';
    protected $primaryKey = 'detrep_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['rep_id', 'admin_id', 'detrep_obs'];

    public function reporte()
    {
        return $this->belongsTo(Reporte::class, 'rep_id', 'rep_id');
    }

    public function admin()
    {
        return $this->belongsTo(Administrador::class, 'admin_id', 'admin_id');
    }
}
