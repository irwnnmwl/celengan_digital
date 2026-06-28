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
        Schema::create('tabungans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tabungan'); // Nama target, misal: "Liburan ke Bali"
            $table->bigInteger('target'); // Nominal target
            $table->bigInteger('terkumpul')->default(0); // Uang yang sudah terkumpul
            $table->date('target_tanggal')->nullable(); // Tenggat waktu (opsional)
            $table->text('catatan')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabungans');
    }
};
