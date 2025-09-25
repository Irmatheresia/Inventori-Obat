<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('obats', function (Blueprint $table) {
        $table->id();
        $table->string('kode_obat')->unique();
        $table->string('nama_obat');
        $table->string('kategori')->nullable();
        $table->string('satuan')->nullable();
        $table->integer('stok_awal')->default(0);
        $table->integer('stok_sisa')->default(0);
        $table->date('tanggal_masuk');
        $table->date('tanggal_exp');
        $table->timestamps();
    });
}

};
