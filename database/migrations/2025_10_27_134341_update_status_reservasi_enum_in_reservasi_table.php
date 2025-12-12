<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan opsi 'batal' pada status_reservasi.
     */
    public function up(): void
    {
        // Pastikan tabel 'reservasi' ada sebelum diubah
        if (Schema::hasTable('reservasi')) {
            Schema::table('reservasi', function (Blueprint $table) {
                // Ubah kolom status_reservasi menjadi ENUM baru
                // Catatan: method ->change() hanya bisa dipakai jika doctrine/dbal sudah terinstal
                DB::statement("ALTER TABLE reservasi MODIFY status_reservasi ENUM('pending', 'selesai', 'batal') DEFAULT 'pending'");
            });
        }
    }

    /**
     * Rollback perubahan (kembali ke enum awal tanpa 'batal').
     */
    public function down(): void
    {
        if (Schema::hasTable('reservasi')) {
            Schema::table('reservasi', function (Blueprint $table) {
                DB::statement("ALTER TABLE reservasi MODIFY status_reservasi ENUM('pending', 'selesai') DEFAULT 'pending'");
            });
        }
    }
};
