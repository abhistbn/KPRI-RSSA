<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DetailAnggotaController extends Controller
{
    public function show($id)
    {
        $anggota = DB::table('MD_ANGGOTA as a')
            ->leftJoin(
                'MD_STATUS_ANGGOTA as s',
                'a.id_status_anggota',
                '=',
                's.id'
            )
            ->select(
                'a.*',
                's.status_anggota as status_anggota_nama'
            )
            ->where('a.id', $id)
            ->first();

        abort_if(!$anggota, 404, 'Data anggota tidak ditemukan.');

        $statusAnggota = $anggota->status_anggota_nama ?? '-';

        $kelompok = DB::table('MD_KELOMPOK')
            ->where('nama_kelompok', $anggota->id_kelompok)
            ->value('nama_kelompok');

        $golongan = DB::table('MD_GOLONGAN_PEGAWAI')
            ->where('id', $anggota->id_golongan)
            ->value('golongan_pegawai');

        $totalSimpanan = (float) DB::table('TR_TABUNGAN_TOTAL')
            ->where('id_nomor_anggota', $anggota->id)
            ->sum('nominal_tabungan_total');

        $riwayatSimpanan = DB::table('TR_SIMPANAN_WAJIB')
            ->where('id_anggota', $anggota->id)
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'halaman_simpanan')
            ->withQueryString();

        $totalTabungan = DB::table('TR_TABUNGAN_TOTAL')
            ->where('id_nomor_anggota', $anggota->id)
            ->selectRaw("
        COALESCE(
            SUM(
                CASE
                    WHEN tanda_transaksi = '+'
                    THEN COALESCE(nominal_tabungan_total, 0)
                    WHEN tanda_transaksi = '-'
                    THEN -COALESCE(nominal_tabungan_total, 0)
                    ELSE 0
                END
            ),
            0
        ) AS saldo ")
            ->value('saldo');

        $totalSimpananWajib = (float) DB::table('TR_SIMPANAN_WAJIB')
            ->where('id_anggota', $anggota->id)
            ->sum('nominal_diterima');

        $totalPinjaman = null;

        $riwayatTransaksi = DB::table('TR_CATATAN_HARIAN')
            ->where('nama_anggota', $anggota->nama_lengkap)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('Anggota.detail', compact(
            'anggota',
            'statusAnggota',
            'kelompok',
            'golongan',
            'totalSimpanan',
            'totalSimpananWajib',
            'totalPinjaman',
            'riwayatSimpanan',
            'riwayatTransaksi'
        ));
    }
}
