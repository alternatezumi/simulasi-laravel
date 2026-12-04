<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titik_parkir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('korwil_id')->nullable()->constrained('korwil');
            $table->foreignId('zona_id')->constrained('zona');
            $table->string('nama_titik');
            $table->string('jenis_kendaraan');
            $table->integer('kapasitas');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('foto_titik')->nullable();
            $table->string('jam_operasional');
            $table->enum('status_peta', ['hijau', 'kuning', 'merah'])->default('kuning');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titik_parkir');
    }
};
