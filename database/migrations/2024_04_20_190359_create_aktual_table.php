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
        Schema::create('aktual', function (Blueprint $table) {
            $table->id();
            $table->String('wilayah');
            $table->date('tanggal');
            $table->double('min');
            $table->double('max');
            $table->double('median');
            $table->string('tipe');
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktual');
    }
};
