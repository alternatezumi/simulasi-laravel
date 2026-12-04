<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan_retribusi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('titik_parkir_id')->constrained('titik_parkir');
            $table->string('kode_referensi')->unique();
            $table->string('periode');
            $table->integer('nominal');
            $table->enum('status', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->foreignId('petugas_id')->nullable()->constrained('users');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_retribusi');
    }
};
