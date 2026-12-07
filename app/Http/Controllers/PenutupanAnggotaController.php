<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenutupanAnggotaController extends Controller
{
    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'bukti_kwitansi' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
            'keterangan_penutupan' => [
                'nullable',
                'string',
                'max:200',
            ],
            'tanggal_penutupan' => [
                'required',
                'date_format:Y-m-d',
            ],
        ], [
            'bukti_kwitansi.required' => 'Bukti atau kwitansi wajib diunggah.',
            'bukti_kwitansi.mimes' => 'Bukti harus berformat JPG, PNG, atau PDF.',
            'bukti_kwitansi.max' => 'Ukuran bukti maksimal 5 MB.',
            'keterangan_penutupan.max' => 'Keterangan maksimal 200 karakter.',
            'tanggal_penutupan.required' => 'Tanggal penutupan wajib diisi.',
            'tanggal_penutupan.date_format' => 'Format tanggal penutupan tidak valid.',
        ]);

        $anggota = DB::table('MD_ANGGOTA')
            ->where('id', $id)
            ->first();

        abort_if(!$anggota, 404, 'Data anggota tidak ditemukan.');

        if (!(bool) $anggota->apakah_masih_aktif) {
            throw ValidationException::withMessages([
                'tanggal_penutupan' => 'Anggota ini sudah tidak aktif.',
            ]);
        }

        $tanggal = Carbon::createFromFormat(
            'Y-m-d',
            $data['tanggal_penutupan']
        )->startOfDay();

        if ($tanggal->isFuture()) {
            throw ValidationException::withMessages([
                'tanggal_penutupan' => 'Tanggal penutupan tidak boleh melebihi hari ini.',
            ]);
        }

        $file = $request->file('bukti_kwitansi');

        // Nama file dibuat pendek agar muat di kolom VARCHAR(20).
        $namaFile = Str::lower(Str::random(8))
            . '.'
            . $file->extension();

        $pathFile = 'penutupan/' . $namaFile;

        Storage::disk('public')->putFileAs(
            'penutupan',
            $file,
            $namaFile
        );

        try {
            DB::transaction(function () use (
                $id,
                $anggota,
                $data,
                $tanggal,
                $namaFile
            ) {
                $catatanLama = trim((string) ($anggota->keterangan ?? ''));
                $catatanBaru = trim((string) ($data['keterangan_penutupan'] ?? ''));

                if ($catatanBaru !== '') {
                    $catatanPenutupan = sprintf(
                        '[Penutupan keanggotaan %s] %s',
                        $tanggal->format('Y-m-d'),
                        $catatanBaru
                    );

                    $keterangan = $catatanLama === ''
                        ? $catatanPenutupan
                        : $catatanLama . "\n" . $catatanPenutupan;
                } else {
                    $keterangan = $anggota->keterangan;
                }

                DB::table('MD_ANGGOTA')
                    ->where('id', $id)
                    ->update([
                        'apakah_masih_aktif' => 0,
                        'tgl_keluar_anggota' => $tanggal->format('Y-m-d'),
                        'faktur_sp_keluar' => $namaFile,
                        'keterangan' => $keterangan,
                    ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathFile);

            throw $e;
        }

        return redirect()
            ->route('anggota.detail', $id)
            ->with('success', 'Keanggotaan berhasil ditutup.');
    }
}