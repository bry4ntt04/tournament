<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posiciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->integer('PJ')->default(0);
            $table->integer('PG')->default(0);
            $table->integer('PE')->default(0);
            $table->integer('PP')->default(0);
            $table->integer('GF')->default(0);
            $table->integer('GC')->default(0);
            $table->integer('PTS')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posiciones');
    }
};