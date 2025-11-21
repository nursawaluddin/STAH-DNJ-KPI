<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kpi_indicators', function (Blueprint $t) {
            $t->unsignedBigInteger('hexa_role_id')->nullable()->after('id');
        });

        // 2) Backfill pakai subquery (NO JOIN, aman untuk SQLite)
        // DB::update("
        //     UPDATE kpi_indicators
        //     SET hexa_role_id = (
        //         SELECT id FROM hexa_roles
        //         WHERE hexa_roles.name = kpi_indicators.role_key
        //         LIMIT 1
        //     )
        //     WHERE role_key IS NOT NULL
        //       AND EXISTS (
        //         SELECT 1 FROM hexa_roles
        //         WHERE hexa_roles.name = kpi_indicators.role_key
        //       )
        // ");

        // 3) (Opsional) Tambah FK hanya jika DB kamu bukan SQLite
        // if (DB::getDriverName() !== 'sqlite') {
        //     Schema::table('kpi_indicators', function (Blueprint $t) {
        //         $t->foreign('hexa_role_id')->references('id')->on('hexa_roles');
        //     });
        // }

        // 4) (Opsional) JANGAN drop 'role_key' di SQLite kecuali kamu siap rebuild tabel.
        // Biarkan dulu agar aman.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kpi_indicators', function (Blueprint $t) {
            $t->dropColumn('hexa_role_id');
        });
    }
};
