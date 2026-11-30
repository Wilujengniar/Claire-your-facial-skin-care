<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sinkronkan schema `bookings` untuk DB yang sudah menjalankan
     * migration lama. Semua langkah aman diulang (idempotent).
     */
    public function up(): void
    {
        // Tambah kolom `phone` jika belum ada.
        if (!Schema::hasColumn('bookings', 'phone')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('phone', 20)->nullable()->after('booking_time');
            });
        }

        // Tambah kolom `address` jika belum ada.
        if (!Schema::hasColumn('bookings', 'address')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->text('address')->nullable()->after('phone');
            });
        }

        // Pastikan `status` memuat `completed`, nullable, default pending.
        //
        // `->change()` sengaja TIDAK dipakai: pada Laravel ia rebuild tabel
        // dan me-recreate foreign key sehingga `bookings_therapist_id_foreign`
        // kehilangan `ON DELETE SET NULL`. Pada MySQL pakai `ALTER ... MODIFY`
        // mentah yang hanya mengubah kolom `status` tanpa menyentuh FK.
        // Pada sqlite `status` sudah dibuat benar oleh `create_bookings_table`.
        $this->syncStatusColumn();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('bookings', 'address')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('address');
            });
        }

        if (Schema::hasColumn('bookings', 'phone')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE `bookings` MODIFY `status` " .
                "ENUM('pending','approved','rejected') NULL DEFAULT 'pending'"
            );
        }
    }

    private function syncStatusColumn(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement(
            "ALTER TABLE `bookings` MODIFY `status` " .
            "ENUM('pending','approved','rejected','completed') NULL DEFAULT 'pending'"
        );
    }
};
