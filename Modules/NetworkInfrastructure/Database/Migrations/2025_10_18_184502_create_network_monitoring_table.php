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
        Schema::create('network_monitoring', function (Blueprint $table) {
            $table->id();
            $table->foreignId('network_equipment_id')->nullable()->constrained('network_equipment')->onDelete('cascade');
            $table->foreignId('node_id')->nullable()->constrained('nodes')->onDelete('cascade');
            $table->timestamp('measurement_date');
            $table->string('monitoring_type');
            $table->enum('status', ['normal', 'warning', 'critical', 'unknown'])->default('unknown');
            $table->json('collected_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_monitoring');
    }
};
