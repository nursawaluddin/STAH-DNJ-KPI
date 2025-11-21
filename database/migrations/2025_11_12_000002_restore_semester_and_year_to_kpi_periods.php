<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_periods', function (Blueprint $table) {
            if (! Schema::hasColumn('kpi_periods', 'semester')) {
                $table->enum('semester', ['ganjil', 'genap'])->nullable()->after('name');
            }
            if (! Schema::hasColumn('kpi_periods', 'year')) {
                // On SQLite this will be created as INTEGER; keep nullable for safe fill
                $table->year('year')->nullable()->after('semester');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kpi_periods', function (Blueprint $table) {
            if (Schema::hasColumn('kpi_periods', 'year')) {
                $table->dropColumn('year');
            }
            if (Schema::hasColumn('kpi_periods', 'semester')) {
                $table->dropColumn('semester');
            }
        });
    }
};

