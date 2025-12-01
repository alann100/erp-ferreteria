<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'pro_id';
    public $incrementing = true; // Asegura autoincrement
    public $timestamps = true;

    protected $fillable = [
        'pro_nombre',
        'pro_categoria',
        'pro_precio',
        'pro_stock',
        'pro_stock_minimo',
        'pro_estado',
    ];
}
