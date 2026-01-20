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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->cascadeOnDelete();
            $table->foreignId('paket_layanan_id')->constrained('paket_layanans')->restrictOnDelete();

            $table->dateTime('tgl_masuk');
            $table->dateTime('tgl_selesai')->nullable();

            $table->decimal('total_berat', 5, 2)->nullable(); // kg
            $table->integer('jumlah_item')->nullable();       // untuk cuci satuan

            $table->string('status', 30)->default('baru');
            $table->decimal('total_bayar', 10, 2)->default(0);

            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
