<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_type')->comment('Tipo: router, ONU, switch, etc.');
            $table->string('model');
            $table->enum('status', ['disponible', 'en_uso', 'en_mantenimiento', 'dañado', 'dado_de_baja'])->default('disponible');
            $table->integer('current_stock')->default(0);
            $table->integer('minimum_stock')->default(0);
            $table->string('location')->nullable()->comment('Ubicación física del stock');
            $table->timestamps();

            // Índices para optimizar búsquedas
            $table->index('equipment_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('equipment');
    }
};
