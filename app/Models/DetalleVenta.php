<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_venta';
    protected $primaryKey = 'det_ven_cod';
    public $timestamps = false;

    protected $fillable = [
        'ven_cod',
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

    // Relación con venta
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'ven_cod', 'ven_cod');
    }
}
