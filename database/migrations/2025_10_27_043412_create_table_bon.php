<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('product_name');
            $table->string('kode_barang');
            $table->integer('quantity');
            $table->string('purpose');
            $table->string('nama_pengebon');
            $table->timestamp('bon_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bon');
    }
};