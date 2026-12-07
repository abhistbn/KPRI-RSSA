
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TR_PINJAMAN', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedSmallInteger('id_anggota');

            $table->string('nomor_pinjaman', 30)->unique();
            $table->string('nama_pinjaman', 100);
            $table->string('kode_pinjaman', 30);

            $table->date('tanggal_pengajuan');
            $table->date('tanggal_pencairan')->nullable();

            $table->decimal('nominal_pinjaman', 15, 2);
            $table->unsignedSmallInteger('jumlah_angsuran');
            $table->decimal('nominal_angsuran', 15, 2);

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_anggota')
                ->references('id')
                ->on('MD_ANGGOTA')
                ->restrictOnDelete();

            $table->index('kode_pinjaman');
            $table->index('tanggal_pengajuan');
            $table->index('tanggal_pencairan');
        });

        Schema::create('TR_PINJAMAN_ANGSURAN', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('id_pinjaman');
            $table->unsignedSmallInteger('angsuran_ke');

            $table->date('tanggal_jatuh_tempo');
            $table->decimal('nominal_angsuran', 15, 2);

            $table->date('tanggal_bayar')->nullable();
            $table->decimal('nominal_dibayar', 15, 2)->default(0);

            $table->string('bukti_pembayaran', 50)->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_pinjaman')
                ->references('id')
                ->on('TR_PINJAMAN')
                ->cascadeOnDelete();

            $table->unique(
                ['id_pinjaman', 'angsuran_ke'],
                'uq_pinjaman_angsuran'
            );

            $table->index('tanggal_jatuh_tempo');
            $table->index('tanggal_bayar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TR_PINJAMAN_ANGSURAN');
        Schema::dropIfExists('TR_PINJAMAN');
    }
};
