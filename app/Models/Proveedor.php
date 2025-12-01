<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedor';
    protected $primaryKey = 'prov_id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'prov_razon_social',
        'prov_direccion',
        'prov_tel',
        'prov_email',
        'prov_ruc',
        'prov_estado',
    ];
}