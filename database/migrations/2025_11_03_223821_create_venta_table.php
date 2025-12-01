<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('venta', function (Blueprint $table) {
            $table->id('ven_id');
            $table->foreignId('cli_id')->constrained('cliente', 'cli_id');
            $table->foreignId('usu_id')->constrained('usuario', 'usu_id');
            $table->date('ven_fecha');
            $table->decimal('ven_total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venta');
    }
};

