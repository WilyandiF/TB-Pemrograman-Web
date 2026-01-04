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
        Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donasi_id'); // ID Campaign yang didonasi
            $table->string('nama_donatur');
            $table->bigInteger('nominal');
            $table->timestamps();

            // Hubungkan ke tabel donasis
            $table->foreign('donasi_id')->references('id')->on('donasis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayats');
    }
};
