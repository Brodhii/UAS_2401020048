<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pemohon', 'admin'])->default('pemohon');
        });
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
        });
        Schema::create('permintaans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->nullable()->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('kendaraan_id')->constrained('kendaraans');
            $table->string('catatan', 200);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->string('catatan_admin', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaans');
        Schema::dropIfExists('kendaraans');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};
