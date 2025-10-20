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
        Schema::create('network_equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('node_id')->constrained('nodes')->onDelete('cascade');
            $table->string('type');
            $table->string('model');
            $table->string('ip')->nullable();
            $table->string('mac_address')->nullable();
            $table->integer('total_ports')->nullable();
            $table->integer('used_ports')->default(0);
            $table->enum('status', ['active', 'inactive', 'maintenance', 'failed'])->default('active');
            $table->string('firmware_version')->nullable();
            $table->text('configuration')->nullable();
            $table->timestamp('last_maintenance')->nullable();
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
        Schema::dropIfExists('network_equipment');
    }
};
