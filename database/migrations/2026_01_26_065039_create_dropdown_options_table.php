<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dropdown_options', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('value');
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->timestamps();
            
            $table->unique(['category', 'value']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('dropdown_options');
    }
};
