<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            if (!Schema::hasColumn('inventaris', 'nama_barang')) {
                $table->string('nama_barang')->after('kode_barang');
            }
            if (!Schema::hasColumn('inventaris', 'merek')) {
                $table->string('merek')->nullable()->after('nama_barang');
            }
            if (!Schema::hasColumn('inventaris', 'jumlah')) {
                $table->integer('jumlah')->default(1)->after('merek');
            }
            if (!Schema::hasColumn('inventaris', 'kondisi_fisik')) {
                $table->string('kondisi_fisik')->default('baik')->after('jumlah');
            }
            if (!Schema::hasColumn('inventaris', 'lokasi_penempatan')) {
                $table->string('lokasi_penempatan')->after('kondisi_fisik');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->dropColumn(['nama_barang', 'merek', 'jumlah', 'kondisi_fisik', 'lokasi_penempatan']);
        });
    }
};