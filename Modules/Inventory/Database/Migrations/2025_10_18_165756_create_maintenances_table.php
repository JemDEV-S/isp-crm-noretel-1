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
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->onDelete('cascade');
            $table->foreignId('maintenance_type_id')->constrained('maintenance_types')->onDelete('restrict');
            $table->dateTime('scheduled_date');
            $table->dateTime('completed_date')->nullable();
            $table->enum('status', ['programado', 'en_proceso', 'completado', 'cancelado'])->default('programado');
            $table->text('observations')->nullable();
            $table->text('result')->nullable()->comment('Resultado del mantenimiento');
            $table->timestamps();

            // Índices para optimizar búsquedas
            $table->index('status');
            $table->index('scheduled_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maintenances');
    }
};
