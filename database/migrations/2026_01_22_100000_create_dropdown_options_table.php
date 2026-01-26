<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dropdown_options', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // 'nama_pengirim', 'nama_penerima', 'kebutuhan_peruntukan', 'deskripsi_barang', 'isi_pcs'
            $table->string('value');
            $table->decimal('harga_satuan', 15, 2)->nullable(); // untuk deskripsi_barang
            $table->timestamps();
            
            $table->index(['category', 'value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dropdown_options');
    }
};