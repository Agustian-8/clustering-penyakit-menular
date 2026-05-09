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
        Schema::create('malarias', function (Blueprint $table) {
            $table->id();
            $table->string('kabupaten_kota');
            $table->integer('jumlah_puskesmas');
            $table->integer('jumlah_kasus');
            $table->integer('mikroskopis');
            $table->integer('rapid_diagnostic_test');
            $table->integer('positif_malaria');
            $table->integer('pengobatan_standar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('malarias');
    }
};