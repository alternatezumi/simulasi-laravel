<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zona', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruas');
            $table->string('kecamatan');
            $table->enum('status_zona', ['diizinkan', 'dilarang']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('tarif_retribusi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zona');
    }
};
