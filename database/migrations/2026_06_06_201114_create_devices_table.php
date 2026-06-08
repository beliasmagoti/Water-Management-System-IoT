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
      Schema::create('devices', function (Blueprint $table) {
    $table->id();

    $table->string('name')->required();

    $table->string('serial_number')->required()->unique();
    $table->string('mqtt_broker_host')->required();
    $table->integer('mqtt_broker_port')->required();
    $table->string('mqtt_topic')->required()->unique();

    $table->string('location')->required();

    $table->string('ip_address')->nullable();

    $table->integer('slave_id')->required();

    $table->boolean('is_online')->default(true);
     $table->index('mqtt_broker_host');
    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};

