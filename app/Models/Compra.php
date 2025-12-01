<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compras';
    protected $primaryKey = 'com_cod';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'com_fecha',
        'prov_id',
        'com_total',
        'com_estado',
    ];

    // Relación con proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'prov_id', 'prov_id');
    }

    // Relación con detalles
    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'com_cod', 'com_cod');
    }
}
