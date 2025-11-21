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
        Schema::create('kpi_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_submission_id')->constrained()->cascadeOnDelete();
            $table->string('label')->nullable(); // "Sertifikat HKI", "Daftar Penelitian"
            $table->string('drive_url');         // link drive bukti
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_evidences');
    }
};
