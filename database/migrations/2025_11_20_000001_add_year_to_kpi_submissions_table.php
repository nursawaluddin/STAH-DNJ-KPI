<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('kpi_submissions', 'year')) {
                $table->year('year')->nullable()->after('kpi_period_id');
            }
        });

        if (! Schema::hasColumn('kpi_submissions', 'year')) {
            return;
        }

        // Backfill existing rows using the linked KPI period year (safe for SQLite).
        DB::table('kpi_submissions')
            ->orderBy('id')
            ->chunkById(100, function ($submissions) {
                foreach ($submissions as $submission) {
                    $year = DB::table('kpi_periods')
                        ->where('id', $submission->kpi_period_id)
                        ->value('year');

                    if (! is_null($year)) {
                        DB::table('kpi_submissions')
                            ->where('id', $submission->id)
                            ->update(['year' => $year]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('kpi_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('kpi_submissions', 'year')) {
                $table->dropColumn('year');
            }
        });
    }
};

