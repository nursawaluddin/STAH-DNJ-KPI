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
        Schema::create('kpi_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('role_key'); // sinkron dgn Hexa Role 'name' (mis: 'Ketua', 'Waka I', dst)
            $table->string('code')->nullable();  // optional: kode indikator
            $table->string('name');              // "Laporan umum STAH", "Rencana kerja LP3M", dll
            $table->decimal('weight', 6, 2);     // % bobot indikator (harus total 100 per role/periode)
            $table->text('description')->nullable();
            $table->string('target_unit')->nullable(); // "dokumen", "video", "link", dll
            $table->decimal('target_value', 12, 2)->nullable(); // target angka jika kuantitatif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_indicators');
    }
};
