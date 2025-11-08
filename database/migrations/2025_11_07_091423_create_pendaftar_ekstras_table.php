<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('pendaftar_ekstras', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('nama');
        $table->string('kelas'); // X, XI, XII
        $table->string('ekstrakurikuler'); // nama ekstra
        $table->text('alasan')->nullable();
        $table->enum('status', ['pending', 'terverifikasi', 'ditolak'])->default('pending');
        $table->text('catatan_guru')->nullable(); // catatan dari guru jika ditolak
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftar_ekstras');
    }
};
