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
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Misal: Bantuan Banjir Sumatra
            $table->text('deskripsi'); // Keterangan kejadian
            $table->string('penyelenggara')->default('BEM ITG'); // Siapa yang mengadakan
            $table->decimal('target_dana', 15, 2); // Target nominal (Rp)
            $table->decimal('dana_terkumpul', 15, 2)->default(0); // Dana saat ini
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
