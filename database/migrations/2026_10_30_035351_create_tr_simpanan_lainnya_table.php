<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TR_SIMPANAN_LAINNYA', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedSmallInteger('id_anggota');
            $table->string('jenis_simpanan', 20);
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal_transaksi');
            $table->string('bukti_transaksi', 50);
            $table->text('keterangan')->nullable();

            $table->index('id_anggota');
            $table->index('jenis_simpanan');

            $table->foreign('id_anggota')
                ->references('id')
                ->on('MD_ANGGOTA');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TR_SIMPANAN_LAINNYA');
    }
};