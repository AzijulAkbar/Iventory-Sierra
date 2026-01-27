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
        Schema::create('galon_keluar', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama_pengirim');
            $table->string('nama_penerima')->nullable();
            $table->string('kebutuhan_peruntukan');
            $table->string('deskripsi_barang');
            $table->integer('satuan_galon');
            $table->decimal('harga_exc_ppn', 15, 2);
            $table->decimal('ppn', 15, 2);
            $table->decimal('harga_inc_ppn', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galon_keluar');
    }
};
