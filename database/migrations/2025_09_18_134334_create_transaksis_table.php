<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('obat_id')->constrained('obats')->onDelete('cascade');
        $table->enum('jenis', ['masuk', 'keluar']);
        $table->integer('jumlah');
        $table->text('keterangan')->nullable();
        $table->date('tanggal');
        $table->timestamps();
    });
}

};
