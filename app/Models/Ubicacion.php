<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $table = 'alrt_ubi';
    protected $primaryKey = 'ubi_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ubi_lat',
        'ubi_lon',
        'ubi_direc',
        'ubi_distrito',
        'ubi_ref'
    ];

    public function reportes()
    {
        return $this->hasMany(Reporte::class, 'ubi_id', 'ubi_id');
    }
}
