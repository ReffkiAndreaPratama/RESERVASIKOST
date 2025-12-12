<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();

            // Foreign key
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('kamar_id')->constrained('kamar')->onDelete('cascade');

            // Kolom reservasi
            $table->dateTime('tanggal_reservasi');
            $table->enum('status_reservasi', ['pending', 'konfirmasi', 'selesai'])->default('pending');

            // Kolom tambahan
            $table->string('nama_penyewa')->nullable();
            $table->date('tanggal_checkin')->nullable();
            $table->date('tanggal_checkout')->nullable();
            $table->integer('jumlah_tamu')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['kamar_id']);
        });

        Schema::dropIfExists('reservasi');
    }
};
