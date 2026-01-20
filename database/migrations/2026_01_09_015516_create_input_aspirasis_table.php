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
        Schema::create('input_aspirasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswas_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('kategoris_id')->constrained('kategoris')->cascadeOnDelete();
            $table->date('tanggal'); // ✅ tambahan tanggal
            $table->string('lokasi', 50);
            $table->string('kamera', 50);
            $table->string('keterangan', 255);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input_aspirasis');
    }
};
