<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'ven_cod';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'ven_fecha',
        'cli_id',
        'ven_total',
        'ven_estado',
    ];

    // Relación con cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cli_id', 'cli_id');
    }

    // Relación con detalles
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'ven_cod', 'ven_cod');
    }
}
