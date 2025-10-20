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
        Schema::create('nodes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('coordinates')->nullable();
            $table->integer('total_capacity');
            $table->integer('used_capacity')->default(0);
            $table->enum('status', ['active', 'inactive', 'maintenance', 'failed'])->default('active');
            $table->string('connection_type')->nullable();
            $table->string('node_type');
            $table->text('technical_configuration')->nullable();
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
        Schema::dropIfExists('nodes');
    }
};
