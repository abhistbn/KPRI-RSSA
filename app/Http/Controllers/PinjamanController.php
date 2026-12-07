<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PinjamanController extends Controller
{
    private const KODE_PINJAMAN = [
        'BANK',
        'BARANG',
        'BAYAR SENDIRI',
        'REMUNERASI',
        'UANG',
    ];

    private function queryPinjaman()
    {
        return DB::table('TR_PINJAMAN as p')
            ->leftJoin('MD_ANGGOTA as a', 'a.id', '=', 'p.id_anggota')
            ->select([
                'p.id',
                'p.id_anggota',
                'p.nomor_pinjaman',
                'p.nama_pinjaman',
                'p.kode_pinjaman',
                'p.tanggal_pengajuan',
                'p.tanggal_pencairan',
                'p.nominal_pinjaman',
                'p.jumlah_angsuran',
                'p.nominal_angsuran',
                'a.nomor_anggota',
                'a.nama_lengkap',
            ])
            ->selectSub(function ($query) {
                $query->from('TR_PINJAMAN_ANGSURAN as pa')
                    ->selectRaw('COALESCE(SUM(pa.nominal_dibayar), 0)')
                    ->whereColumn('pa.id_pinjaman', 'p.id');
            }, 'total_dibayar')
            ->selectSub(function ($query) {
                $query->from('TR_PINJAMAN_ANGSURAN as pa')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('pa.id_pinjaman', 'p.id')
                    ->whereColumn('pa.nominal_dibayar', '<', 'pa.nominal_angsuran')
                    ->whereDate('pa.tanggal_jatuh_tempo', '<', now()->toDateString());
            }, 'jumlah_angsuran_terlambat')
            ->selectRaw("
                CASE
                    WHEN p.nominal_pinjaman - (
                        SELECT COALESCE(SUM(pa.nominal_dibayar), 0)
                        FROM TR_PINJAMAN_ANGSURAN pa
                        WHERE pa.id_pinjaman = p.id
                    ) <= 0 THEN 'Lunas'
                    WHEN EXISTS (
                        SELECT 1
                        FROM TR_PINJAMAN_ANGSURAN pa
                        WHERE pa.id_pinjaman = p.id
                        AND pa.nominal_dibayar < pa.nominal_angsuran
                        AND pa.tanggal_jatuh_tempo < ?
                    ) THEN 'Lewat Jatuh Tempo'
                    ELSE 'Aktif'
                END AS status_pinjaman
            ", [now()->toDateString()])
            ->selectRaw("
                GREATEST(
                    p.nominal_pinjaman - (
                        SELECT COALESCE(SUM(pa.nominal_dibayar), 0)
                        FROM TR_PINJAMAN_ANGSURAN pa
                        WHERE pa.id_pinjaman = p.id
                    ),
                    0
                ) AS sisa_pinjaman
            ");
    }

    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $kode = $request->query('kode', '');
        $status = $request->query('status', '');
        $periode = $request->query('periode', '');

        $perPage = (int) $request->query('per_page', 10);

        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        if (! in_array($kode, self::KODE_PINJAMAN, true)) {
            $kode = '';
        }

        $query = $this->queryPinjaman();

        $query->when($search !== '', function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('a.nomor_anggota', 'like', "%{$search}%")
                    ->orWhere('a.nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('p.nomor_pinjaman', 'like', "%{$search}%")
                    ->orWhere('p.nama_pinjaman', 'like', "%{$search}%");
            });
        });

        $query->when($kode !== '', function ($query) use ($kode) {
            $query->where('p.kode_pinjaman', $kode);
        });

        $query->when(
            in_array($status, ['Aktif', 'Lunas', 'Lewat Jatuh Tempo'], true),
            function ($query) use ($status) {
                $query->whereRaw("
                    CASE
                        WHEN p.nominal_pinjaman - (
                            SELECT COALESCE(SUM(pa.nominal_dibayar), 0)
                            FROM TR_PINJAMAN_ANGSURAN pa
                            WHERE pa.id_pinjaman = p.id
                        ) <= 0 THEN 'Lunas'
                        WHEN EXISTS (
                            SELECT 1
                            FROM TR_PINJAMAN_ANGSURAN pa
                            WHERE pa.id_pinjaman = p.id
                            AND pa.nominal_dibayar < pa.nominal_angsuran
                            AND pa.tanggal_jatuh_tempo < ?
                        ) THEN 'Lewat Jatuh Tempo'
                        ELSE 'Aktif'
                    END = ?
                ", [now()->toDateString(), $status]);
            }
        );

        if (preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $query->whereRaw(
                "DATE_FORMAT(p.tanggal_pengajuan, '%Y-%m') = ?",
                [$periode]
            );
        } else {
            $periode = '';
        }

        $pinjaman = $query
            ->orderByDesc('p.tanggal_pengajuan')
            ->orderByDesc('p.id')
            ->paginate($perPage)
            ->withQueryString();

        $ringkasan = DB::table('TR_PINJAMAN as p')
            ->selectRaw('COUNT(*) AS jumlah_pinjaman')
            ->selectRaw('COALESCE(SUM(p.nominal_pinjaman), 0) AS total_pinjaman')
            ->selectRaw("
                COALESCE(SUM(
                    GREATEST(
                        p.nominal_pinjaman - (
                            SELECT COALESCE(SUM(pa.nominal_dibayar), 0)
                            FROM TR_PINJAMAN_ANGSURAN pa
                            WHERE pa.id_pinjaman = p.id
                        ),
                        0
                    )
                ), 0) AS total_sisa_pinjaman
            ")
            ->first();

        $jumlahAktif = DB::table('TR_PINJAMAN as p')
            ->whereRaw("
                p.nominal_pinjaman - (
                    SELECT COALESCE(SUM(pa.nominal_dibayar), 0)
                    FROM TR_PINJAMAN_ANGSURAN pa
                    WHERE pa.id_pinjaman = p.id
                ) > 0
            ")
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('TR_PINJAMAN_ANGSURAN as pa')
                    ->whereColumn('pa.id_pinjaman', 'p.id')
                    ->whereColumn('pa.nominal_dibayar', '<', 'pa.nominal_angsuran')
                    ->whereDate('pa.tanggal_jatuh_tempo', '<', now()->toDateString());
            })
            ->count();

        $jumlahTerlambat = DB::table('TR_PINJAMAN as p')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('TR_PINJAMAN_ANGSURAN as pa')
                    ->whereColumn('pa.id_pinjaman', 'p.id')
                    ->whereColumn('pa.nominal_dibayar', '<', 'pa.nominal_angsuran')
                    ->whereDate('pa.tanggal_jatuh_tempo', '<', now()->toDateString());
            })
            ->count();

        $daftarKode = self::KODE_PINJAMAN;

        return view('Pinjaman.index', compact(
            'pinjaman',
            'search',
            'kode',
            'status',
            'periode',
            'perPage',
            'ringkasan',
            'jumlahAktif',
            'jumlahTerlambat',
            'daftarKode'
        ));
    }

    public function create()
    {
        return view('Pinjaman.tambah');
    }

    public function cariAnggota(Request $request)
    {
        $search = trim($request->query('search', ''));

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $anggota = DB::table('MD_ANGGOTA')
            ->select('id', 'nomor_anggota', 'nama_lengkap')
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

    public function show($id)
    {
        $pinjaman = DB::table('TR_PINJAMAN as p')
            ->leftJoin('MD_ANGGOTA as a', 'a.id', '=', 'p.id_anggota')
            ->select([
                'p.*',
                'a.nomor_anggota',
                'a.nama_lengkap',
            ])
            ->where('p.id', $id)
            ->first();

        if (! $pinjaman) {
            abort(404);
        }

        $angsuran = DB::table('TR_PINJAMAN_ANGSURAN')
            ->where('id_pinjaman', $id)
            ->orderBy('angsuran_ke')
            ->get();

        $totalDibayar = $angsuran->sum('nominal_dibayar');

        $sisaPinjaman = max(
            0,
            (float) $pinjaman->nominal_pinjaman - (float) $totalDibayar
        );

        $jumlahAngsuranLunas = $angsuran->filter(function ($item) {
            return (float) $item->nominal_dibayar >= (float) $item->nominal_angsuran;
        })->count();

        return view('Pinjaman.detail-pinjaman', compact(
            'pinjaman',
            'angsuran',
            'totalDibayar',
            'sisaPinjaman',
            'jumlahAngsuranLunas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_anggota' => [
                'required',
                'integer',
                'exists:MD_ANGGOTA,id',
            ],
            'nomor_pinjaman' => [
                'required',
                'string',
                'max:50',
                'unique:TR_PINJAMAN,nomor_pinjaman',
            ],
            'nama_pinjaman' => [
                'required',
                'string',
                'max:100',
            ],
            'kode_pinjaman' => [
                'required',
                'string',
                'in:' . implode(',', self::KODE_PINJAMAN),
            ],
            'tanggal_pengajuan' => [
                'required',
                'date',
            ],
            'tanggal_pencairan' => [
                'required',
                'date',
                'after_or_equal:tanggal_pengajuan',
            ],
            'nominal_pinjaman' => [
                'required',
                'numeric',
                'min:1',
            ],
            'jumlah_angsuran' => [
                'required',
                'integer',
                'min:1',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'id_anggota.required' => 'Pilih anggota terlebih dahulu.',
            'id_anggota.exists' => 'Anggota yang dipilih tidak ditemukan.',
            'nomor_pinjaman.required' => 'Nomor pinjaman wajib diisi.',
            'nomor_pinjaman.unique' => 'Nomor pinjaman sudah digunakan.',
            'kode_pinjaman.in' => 'Pilih kode pinjaman yang tersedia.',
            'tanggal_pencairan.after_or_equal' => 'Tanggal pencairan tidak boleh sebelum tanggal pengajuan.',
        ]);

        $nominalPinjaman = (float) $validated['nominal_pinjaman'];
        $jumlahAngsuran = (int) $validated['jumlah_angsuran'];

        $totalDalamSen = (int) round($nominalPinjaman * 100);
        $nominalDasar = intdiv($totalDalamSen, $jumlahAngsuran);
        $sisaPembagian = $totalDalamSen % $jumlahAngsuran;

        DB::transaction(function () use (
            $validated,
            $jumlahAngsuran,
            $nominalDasar,
            $sisaPembagian
        ) {
            $idPinjaman = DB::table('TR_PINJAMAN')->insertGetId([
                'id_anggota' => $validated['id_anggota'],
                'nomor_pinjaman' => $validated['nomor_pinjaman'],
                'nama_pinjaman' => $validated['nama_pinjaman'],
                'kode_pinjaman' => $validated['kode_pinjaman'],
                'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
                'tanggal_pencairan' => $validated['tanggal_pencairan'],
                'nominal_pinjaman' => $validated['nominal_pinjaman'],
                'jumlah_angsuran' => $jumlahAngsuran,
                'nominal_angsuran' => $nominalDasar / 100,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $tanggalPencairan = Carbon::parse(
                $validated['tanggal_pencairan']
            );

            for ($i = 1; $i <= $jumlahAngsuran; $i++) {
                $nominalAngsuranSen = $nominalDasar;

                if ($i === $jumlahAngsuran) {
                    $nominalAngsuranSen += $sisaPembagian;
                }

                $tanggalJatuhTempo = $tanggalPencairan
                    ->copy()
                    ->addMonthsNoOverflow($i);

                DB::table('TR_PINJAMAN_ANGSURAN')->insert([
                    'id_pinjaman' => $idPinjaman,
                    'angsuran_ke' => $i,
                    'tanggal_jatuh_tempo' => $tanggalJatuhTempo->toDateString(),
                    'nominal_angsuran' => $nominalAngsuranSen / 100,
                    'nominal_dibayar' => 0,
                    'keterangan' => null,
                ]);
            }
        });

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Data pinjaman dan jadwal angsuran berhasil ditambahkan.');
    }

    public function bayarAngsuran(Request $request, $id, $angsuranId)
    {
        $validated = $request->validate([
            'tanggal_bayar' => ['required', 'date'],
            'nominal_dibayar' => ['required', 'numeric', 'min:0.01'],
            'bukti_pembayaran' => ['nullable', 'string', 'max:50'],
        ]);

        $angsuran = DB::table('TR_PINJAMAN_ANGSURAN')
            ->where('id', $angsuranId)
            ->where('id_pinjaman', $id)
            ->first();

        if (! $angsuran) {
            abort(404);
        }

        if ((float) $angsuran->nominal_dibayar >= (float) $angsuran->nominal_angsuran) {
            return back()->with('error', 'Angsuran ini sudah lunas.');
        }

        if (
            abs(
                (float) $validated['nominal_dibayar']
                    - (float) $angsuran->nominal_angsuran
            ) > 0.005
        ) {
            return back()->withErrors([
                'nominal_dibayar' => 'Nominal pembayaran harus sesuai dengan nominal angsuran.',
            ])->withInput();
        }

        DB::table('TR_PINJAMAN_ANGSURAN')
            ->where('id', $angsuranId)
            ->update([
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'nominal_dibayar' => $validated['nominal_dibayar'],
                'bukti_pembayaran' => $validated['bukti_pembayaran'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('pinjaman.show', $id)
            ->with('success', 'Pembayaran angsuran berhasil disimpan.');
    }
}
