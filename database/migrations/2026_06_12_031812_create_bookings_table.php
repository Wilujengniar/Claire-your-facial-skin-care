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
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('treatment');

            $table->date('booking_date');

            $table->time('booking_time');

            // Nomor kontak customer
            $table->string('phone', 20)->nullable();

            // Alamat rumah (dipakai bila place = home)
            $table->text('address')->nullable();

            $table->text('notes')->nullable();

            $table->enum(
                'status',
                ['pending', 'approved', 'rejected', 'completed']
            )->nullable()->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
