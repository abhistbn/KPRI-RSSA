<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TambahSimpananController extends Controller
{
    public function index()
    {
        return view('Simpanan.tambah');
    }

    public function cariAnggota(Request $request)
    {
        $search = trim($request->query('search', ''));

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $anggota = DB::table('MD_ANGGOTA')
            ->select([
                'id',
                'nomor_anggota',
                'nama_lengkap',
                'nip_nbi',
                'apakah_masih_aktif',
            ])
            ->where('apakah_masih_aktif', 1)
            ->where(function ($query) use ($search) {
                $query->where('nomor_anggota', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            })
            ->orderBy('nama_lengkap')
            ->limit(10)
            ->get();

        return response()->json($anggota);
    }
}