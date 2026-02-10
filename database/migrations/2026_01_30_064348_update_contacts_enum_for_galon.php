<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE contacts MODIFY COLUMN type ENUM('pengirim', 'penerima', 'customer', 'kebutuhan') NOT NULL");
        DB::statement("ALTER TABLE contacts MODIFY COLUMN category ENUM('masuk', 'keluar', 'galon_masuk', 'galon_keluar') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE contacts MODIFY COLUMN type ENUM('pengirim', 'penerima', 'customer') NOT NULL");
        DB::statement("ALTER TABLE contacts MODIFY COLUMN category ENUM('masuk', 'keluar') NOT NULL");
    }
};
