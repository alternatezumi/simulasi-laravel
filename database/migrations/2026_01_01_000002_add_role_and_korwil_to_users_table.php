<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['jukir', 'korwil', 'dishub_verif', 'dishub_retribusi'])->default('jukir')->after('password');
            $table->string('no_hp')->nullable()->after('role');
            $table->foreignId('korwil_id')->nullable()->after('no_hp')->constrained('korwil')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['korwil_id']);
            $table->dropColumn(['role', 'no_hp', 'korwil_id']);
        });
    }
};
