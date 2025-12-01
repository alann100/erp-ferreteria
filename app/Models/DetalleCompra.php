<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    protected $table = 'detalle_compra';
    protected $primaryKey = 'det_com_cod';
    public $timestamps = false;

    protected $fillable = [
        'com_cod',
        'pro_id',
        'det_cantidad',
        'det_precio',
        'det_subtotal',
    ];

    // Relación con producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'pro_id', 'pro_id');
    }

    // Relación con compra
    public function compra()
    {
        return $this->belongsTo(Compra::class, 'com_cod', 'com_cod');
    }
}
