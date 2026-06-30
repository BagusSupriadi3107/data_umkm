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
        Schema::create('umkm', function (Blueprint $table) {
            $table->id('umkm_id');
            $table->string('nama_pemilik');
            $table->string('nama_usaha');
            $table->string('nik');
            $table->string('alamat');
            $table->string('kontak');
            $table->unsignedBigInteger('ju_id');
            $table->unsignedBigInteger('su_id');
            $table->timestamps();

            // Relasi ke tabel jenisusaha
            $table->foreign('ju_id')
                ->references('ju_id')->on('jenisusaha')
                ->onUpdate('cascade')->onDelete('cascade');

            // Relasi ke tabel statususaha
            $table->foreign('su_id')
                ->references('su_id')->on('statususaha')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
