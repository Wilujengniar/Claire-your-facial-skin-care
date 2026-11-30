<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel skeleton kosong `products` & `logins`.
     * Model `Product` & `Login` dihapus karena tidak dipakai di mana pun.
     */
    public function up(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('logins');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('logins', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
