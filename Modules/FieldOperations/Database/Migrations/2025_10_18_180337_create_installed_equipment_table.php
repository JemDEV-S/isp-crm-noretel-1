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
        Schema::create('installed_equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('installation_id')->constrained('installations')->onDelete('cascade');
            $table->foreignId('equipment_id')->constrained('equipment')->onDelete('restrict');
            $table->string('serial')->unique();
            $table->string('mac_address')->nullable();
            $table->enum('status', ['installed', 'active', 'inactive', 'removed', 'faulty'])->default('installed');
            $table->timestamps();

            $table->index('installation_id');
            $table->index('equipment_id');
            $table->index('serial');
            $table->index('mac_address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installed_equipment');
    }
};
