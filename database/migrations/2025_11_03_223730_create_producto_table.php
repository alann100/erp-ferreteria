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
        Schema::create('producto', function (Blueprint $table) {
            $table->id('pro_id');
            $table->string('pro_nombre', 100);
            $table->string('pro_categoria', 50);
            $table->decimal('pro_precio', 10, 2);
            $table->integer('pro_stock');
            $table->integer('pro_stock_minimo')->default(5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};

