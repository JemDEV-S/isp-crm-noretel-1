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
        Schema::create('network_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitoring_id')->constrained('network_monitoring')->onDelete('cascade');
            $table->string('name');
            $table->string('metric_type');
            $table->decimal('value', 15, 4);
            $table->string('unit');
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
        Schema::dropIfExists('network_metrics');
    }
};
