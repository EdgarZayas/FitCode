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
        Schema::create('horarios', function (Blueprint $table) {
    $table->id();
    $table->string('dia'); // Lunes, Martes, etc.
    $table->time('hora_apertura')->nullable();
    $table->time('hora_cierre')->nullable();
    $table->boolean('resaltado')->default(false); // feriado / especial
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
