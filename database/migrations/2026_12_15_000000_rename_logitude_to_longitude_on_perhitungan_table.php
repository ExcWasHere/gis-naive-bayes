<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perhitungan', function (Blueprint $table) {
            $table->renameColumn('logitude', 'longitude');
        });
    }

    public function down(): void
    {
        Schema::table('perhitungan', function (Blueprint $table) {
            $table->renameColumn('longitude', 'logitude');
        });
    }
};
