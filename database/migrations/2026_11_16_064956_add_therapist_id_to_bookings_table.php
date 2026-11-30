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
        Schema::table('bookings', function (Blueprint $table) {
            // Aman dijalankan walau kolom sudah ditambahkan manual sebelumnya.
            if (!Schema::hasColumn('bookings', 'therapist_id')) {
                $table->foreignId('therapist_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'therapist_id')) {
                $table->dropConstrainedForeignId('therapist_id');
            }
        });
    }
};
