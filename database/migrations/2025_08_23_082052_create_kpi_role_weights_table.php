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
        Schema::create('kpi_role_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_period_id')->constrained('kpi_periods')->cascadeOnDelete();
            $table->string('role_key');          // 'Ketua', 'Waka I', 'LP3M', dll
            $table->decimal('weight', 6, 2);     // bobot total role vs role lain (jika ada agregasi lintas role)
            $table->timestamps();
            $table->unique(['kpi_period_id','role_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_role_weights');
    }
};
