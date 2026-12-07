<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class SimpananController extends Controller
{

    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        $periode = $request->query('periode', '');
        $jenisFilter = $request->query('jenis_simpanan', '');
        $statusFilter = $request->query('status', '');

        if (!in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $jenisSimpanan = [
            'pokok' => 'Simpanan Pokok',
            'wajib' => 'Simpanan Wajib',
            'sukarela' => 'Simpanan Sukarela',
            'berjangka' => 'Simpanan Berjangka',
        ];

        $status = [
            1 => 'Aktif',
            0 => 'Tidak Aktif',
        ];

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = '';
        }

        if (!array_key_exists($jenisFilter, ['' => 'Semua'] + $jenisSimpanan)) {
            $jenisFilter = '';
        }

        // Data simpanan wajib
        $simpananWajib = DB::table('TR_SIMPANAN_WAJIB as sw')
            ->leftJoin('MD_ANGGOTA as a', 'a.id', '=', 'sw.id_anggota')
            ->selectRaw("
            sw.id,
            sw.id_anggota,
            'wajib' as jenis_simpanan,
            sw.tanggal_bayar as tanggal_transaksi,
            sw.periode_bayar,
            sw.nominal_diterima as nominal,
            sw.bukti_kwitansi as bukti_transaksi,
            sw.keterangan,
            a.nomor_anggota,
            a.nama_lengkap,
            a.apakah_masih_aktif
        ");

        // Data simpanan pokok, sukarela, dan berjangka
        $simpananLainnya = DB::table('TR_SIMPANAN_LAINNYA as sl')
            ->leftJoin('MD_ANGGOTA as a', 'a.id', '=', 'sl.id_anggota')
            ->selectRaw("
            sl.id,
            sl.id_anggota,
            sl.jenis_simpanan,
            sl.tanggal_transaksi,
            NULL as periode_bayar,
            sl.nominal,
            sl.bukti_transaksi,
            sl.keterangan,
            a.nomor_anggota,
            a.nama_lengkap,
            a.apakah_masih_aktif
        ");

        // Gabungkan kedua sumber data
        $gabungan = $simpananWajib->unionAll($simpananLainnya);

        // Terapkan pencarian dan filter pada data gabungan
        $query = DB::query()
            ->fromSub($gabungan, 's');

        $query->when($search !== '', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nomor_anggota', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('bukti_transaksi', 'like', "%{$search}%");
            });
        });

        $query->when($periode !== '', function ($q) use ($periode) {
            $q->whereYear('tanggal_transaksi', substr($periode, 0, 4))
                ->whereMonth('tanggal_transaksi', substr($periode, 5, 2));
        });

        $query->when($jenisFilter !== '', function ($q) use ($jenisFilter) {
            $q->where('jenis_simpanan', $jenisFilter);
        });

        $query->when($statusFilter !== '', function ($q) use ($statusFilter) {
            $q->where('apakah_masih_aktif', (int) $statusFilter);
        });

        $simpanan = $query
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $totalSaldo = DB::table('TR_TABUNGAN_TOTAL')
            ->sum('nominal_tabungan_total');

        $jumlahAnggota = DB::table('MD_ANGGOTA')->count();

        $transaksiBulanIni = DB::table('TR_SIMPANAN_WAJIB')
            ->whereYear('tanggal_bayar', now()->year)
            ->whereMonth('tanggal_bayar', now()->month)
            ->count()
            + DB::table('TR_SIMPANAN_LAINNYA')
            ->whereYear('tanggal_transaksi', now()->year)
            ->whereMonth('tanggal_transaksi', now()->month)
            ->count();

        return view('Simpanan.simpanan', compact(
            'simpanan',
            'search',
            'perPage',
            'totalSaldo',
            'jumlahAnggota',
            'transaksiBulanIni',
            'jenisSimpanan',
            'status',
            'periode',
            'statusFilter',
            'jenisFilter'
        ));
    }

    public function create()
    {
        return view('Simpanan.tambah-simpanan');
    }

    public function cariAnggota(Request $request)
    {
        $search = trim($request->query('search', ''));

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $anggota = DB::table('MD_ANGGOTA')
            ->select(
                'id',
                'nomor_anggota',
                'nama_lengkap',
                'nip_nbi'
            )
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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_anggota' => [
                'required',
                'integer',
                Rule::exists('MD_ANGGOTA', 'id')
                    ->where('apakah_masih_aktif', 1),
            ],
            'jenis_simpanan' => [
                'required',
                Rule::in(['wajib', 'pokok', 'sukarela', 'berjangka']),
            ],
            'nominal' => ['required', 'numeric', 'min:1'],
            'tanggal_transaksi' => ['required', 'date'],
            'bukti_transaksi' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:200'],
            'periode_bayar' => [
                'required_if:jenis_simpanan,wajib',
                'nullable',
                'date_format:Y-m',
            ],
            'jumlah_bulan' => [
                'required_if:jenis_simpanan,wajib',
                'nullable',
                'integer',
                'min:1',
                'max:120',
            ],
        ], [
            'id_anggota.required' => 'Pilih anggota terlebih dahulu.',
            'id_anggota.exists' => 'Anggota tidak ditemukan atau sudah tidak aktif.',
            'jenis_simpanan.required' => 'Pilih jenis simpanan.',
            'jenis_simpanan.in' => 'Jenis simpanan tidak valid.',
            'nominal.required' => 'Nominal simpanan harus diisi.',
            'nominal.min' => 'Nominal simpanan minimal Rp1.',
            'tanggal_transaksi.required' => 'Tanggal transaksi harus diisi.',
            'bukti_transaksi.required' => 'Nomor bukti transaksi harus diisi.',
            'periode_bayar.required_if' => 'Periode bayar wajib diisi untuk simpanan wajib.',
            'jumlah_bulan.required_if' => 'Jumlah bulan wajib diisi untuk simpanan wajib.',
            'jumlah_bulan.max' => 'Jumlah bulan maksimal 120.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        try {
            DB::transaction(function () use ($data) {
                if ($data['jenis_simpanan'] === 'wajib') {
                    $jumlahBulan = (int) $data['jumlah_bulan'];
                    $totalNominal = (float) $data['nominal'];

                    $nominalPerBulan = floor(
                        ($totalNominal / $jumlahBulan) * 100
                    ) / 100;

                    $sisaNominal = round(
                        $totalNominal - ($nominalPerBulan * ($jumlahBulan - 1)),
                        2
                    );

                    $periodeAwal = Carbon::createFromFormat(
                        'Y-m',
                        $data['periode_bayar']
                    )->startOfMonth();

                    for ($i = 0; $i < $jumlahBulan; $i++) {
                        $periodeTransaksi = $periodeAwal
                            ->copy()
                            ->addMonthsNoOverflow($i);

                        $nominalSaatIni = ($i === $jumlahBulan - 1)
                            ? $sisaNominal
                            : $nominalPerBulan;

                        DB::table('TR_SIMPANAN_WAJIB')->insert([
                            'id_anggota' => $data['id_anggota'],
                            'periode_bayar' => $periodeTransaksi->toDateTimeString(),
                            'tanggal_bayar' => $data['tanggal_transaksi'],
                            'bukti_kwitansi' => $data['bukti_transaksi'],
                            'nominal_wajib' => $nominalSaatIni,
                            'nominal_diterima' => $nominalSaatIni,
                            'keterangan' => $data['keterangan'] ?? null,
                        ]);
                    }
                } else {
                    DB::table('TR_SIMPANAN_LAINNYA')->insert([
                        'id_anggota' => $data['id_anggota'],
                        'jenis_simpanan' => $data['jenis_simpanan'],
                        'nominal' => $data['nominal'],
                        'tanggal_transaksi' => $data['tanggal_transaksi'],
                        'bukti_transaksi' => $data['bukti_transaksi'],
                        'keterangan' => $data['keterangan'] ?? null,
                    ]);
                }
            });

            return redirect()
                ->route('simpanan.index')
                ->with('success', 'Data simpanan berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data simpanan gagal disimpan. Periksa kembali struktur tabel dan data yang dimasukkan.'
                );
        }
    }
}
