<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perhitungan', function (Blueprint $table) {
            $table->date('tanggal_awal')->nullable()->after('wilayah');
            $table->date('tanggal_akhir')->nullable()->after('tanggal_awal');
            $table->string('nb_class')->nullable()->after('keterangan');
            $table->double('nb_probability')->nullable()->after('nb_class');
            $table->unsignedInteger('jumlah_data')->nullable()->after('nb_probability');
            $table->json('nb_detail')->nullable()->after('jumlah_data');
        });
    }

    public function down(): void
    {
        Schema::table('perhitungan', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_awal',
                'tanggal_akhir',
                'nb_class',
                'nb_probability',
                'jumlah_data',
                'nb_detail',
            ]);
        });
    }
};