<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('housekeepers', function (Blueprint $table) {
            if (!Schema::hasColumn('housekeepers', 'nama')) {
                $table->string('nama')->after('id');
            }
            if (!Schema::hasColumn('housekeepers', 'no_hp')) {
                $table->string('no_hp')->after('nama');
            }
            if (!Schema::hasColumn('housekeepers', 'area_penanganan')) {
                $table->string('area_penanganan')->after('no_hp');
            }
            if (!Schema::hasColumn('housekeepers', 'tugas_kebersihan_harian')) {
                $table->text('tugas_kebersihan_harian')->after('area_penanganan');
            }
            if (!Schema::hasColumn('housekeepers', 'shift')) {
                $table->string('shift')->default('pagi')->after('tugas_kebersihan_harian');
            }
            if (!Schema::hasColumn('housekeepers', 'status')) {
                $table->string('status')->default('aktif')->after('shift');
            }
        });
    }

    public function down(): void
    {
        Schema::table('housekeepers', function (Blueprint $table) {
            $table->dropColumn(['nama', 'no_hp', 'area_penanganan', 'tugas_kebersihan_harian', 'shift', 'status']);
        });
    }
};