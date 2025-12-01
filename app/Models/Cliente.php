<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'cli_id';
    public $incrementing = true; // Asegura autoincrement
    public $timestamps = true;

    protected $fillable = [
        'cli_nombre',
        'cli_apellido',
        'cli_ci',
        'cli_ruc',
        'cli_tel',
        'cli_email',
        'cli_estado',
    ];
}
