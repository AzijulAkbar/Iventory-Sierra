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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // pengirim, penerima, Kebutuhan & Peruntukan, kebutuhan
            $table->string('category'); // masuk, keluar, galon_masuk, galon_keluar
            $table->string('price_type')->nullable();
            $table->timestamps();
            
            $table->unique(['name', 'type', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
