<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->year('tahun_terbit');
            $table->string('isbn')->unique();
            $table->unsignedBigInteger('kategori_id');
            $table->integer('jumlah');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->foreign('kategori_id')->references('id')->on('kategori_bukus')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
