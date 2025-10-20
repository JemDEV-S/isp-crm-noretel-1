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
        Schema::create('network_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('network_equipment_id')->nullable()->constrained('network_equipment')->onDelete('cascade');
            $table->foreignId('node_id')->nullable()->constrained('nodes')->onDelete('cascade');
            $table->string('alert_type');
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->text('description');
            $table->timestamp('alert_date');
            $table->enum('status', ['open', 'acknowledged', 'resolved', 'closed'])->default('open');
            $table->json('additional_data')->nullable();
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
        Schema::dropIfExists('network_alerts');
    }
};
