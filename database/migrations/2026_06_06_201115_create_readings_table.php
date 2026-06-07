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
       Schema::create('readings', function (Blueprint $table) {
    $table->id();

    $table->foreignId('device_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->float('flow_rate')->nullable();

    $table->float('total_volume')->nullable();

    $table->float('pressure')->nullable();

    $table->float('temperature')->nullable();

    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
