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
        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu');
            $table->foreignId('input_aspirasis_id')->constrained('input_aspirasis')->cascadeOnDelete();
            $table->foreignId('siswas_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('kategoris_id')->constrained('kategoris')->cascadeOnDelete();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
