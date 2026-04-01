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
        Schema::create('data_peminjamen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_alat');
            $table->foreign('id_alat')->references('id')->on('alats')->onDelete('cascade');
            $table->string('nama_peminjam');
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali');
            $table->enum('kondisi', ['baik','rusak'])->default('baik');
            $table->enum('status',['belum_kembali','selesai'])->default('belum_kembali');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_peminjamen');
    }
};
