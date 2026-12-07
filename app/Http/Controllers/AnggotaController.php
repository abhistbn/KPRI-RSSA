<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\StatusAnggota;
use App\Models\Kelompok;
use App\Models\GolonganPegawai;
use App\Models\SatuanKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AnggotaController extends Controller
{
    /**
     * Menampilkan daftar anggota, pencarian, filter, dan ringkasan.
     */
    public function index()
    {
        $filters = session('anggota_filters', [
            'search' => '',
            'status' => '',
            'golongan' => '',
            'kelompok' => '',
        ]);

        $query = Anggota::query()
            ->leftJoin(
                'MD_STATUS_ANGGOTA as status_ref',
                'MD_ANGGOTA.id_status_anggota',
                '=',
                'status_ref.id'
            )
            ->select(
                'MD_ANGGOTA.*',
                'status_ref.status_anggota as status_anggota_nama'
            );

        if (($filters['search'] ?? '') !== '') {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('MD_ANGGOTA.nomor_anggota', 'like', "%{$search}%")
                    ->orWhere('MD_ANGGOTA.nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('MD_ANGGOTA.nip_nbi', 'like', "%{$search}%")
                    ->orWhere('MD_ANGGOTA.nip_baru', 'like', "%{$search}%");
            });
        }

        if (($filters['status'] ?? '') !== '') {
            $query->where(
                'MD_ANGGOTA.apakah_masih_aktif',
                (int) $filters['status']
            );
        }

        if (($filters['golongan'] ?? '') !== '') {
            $query->where(
                'MD_ANGGOTA.id_status_anggota',
                $filters['golongan']
            );
        }

        if (($filters['kelompok'] ?? '') !== '') {
            $query->where(
                'MD_ANGGOTA.id_kelompok',
                $filters['kelompok']
            );
        }

        $anggota = $query
            ->orderBy('MD_ANGGOTA.nama_lengkap')
            ->orderBy('MD_ANGGOTA.id')
            ->paginate(10)
            ->withQueryString();

        $totalAnggota = Anggota::count();

        $anggotaAktif = Anggota::where(
            'apakah_masih_aktif',
            1
        )->count();

        $anggotaNonaktif = Anggota::where(
            'apakah_masih_aktif',
            0
        )->count();

        $daftarStatusAnggota = StatusAnggota::orderBy('id')->get();
        $daftarKelompok = Kelompok::orderBy('nama_kelompok')->get();

        return view('Anggota.anggota', compact(
            'anggota',
            'filters',
            'totalAnggota',
            'anggotaAktif',
            'anggotaNonaktif',
            'daftarStatusAnggota',
            'daftarKelompok'
        ));
    }

    /**
     * Menyimpan pilihan filter ke session.
     */
    public function filter(Request $request)
    {
        if ($request->input('reset') === '1') {
            session()->forget('anggota_filters');

            return redirect()->route('anggota');
        }

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['0', '1'])],
            'golongan' => [
                'nullable',
                'integer',
                'exists:MD_STATUS_ANGGOTA,id',
            ],
            'kelompok' => [
                'nullable',
                'string',
                'max:5',
                'exists:MD_KELOMPOK,nama_kelompok',
            ],
        ]);

        session([
            'anggota_filters' => [
                'search' => trim($validated['search'] ?? ''),
                'status' => $validated['status'] ?? '',
                'golongan' => $validated['golongan'] ?? '',
                'kelompok' => $validated['kelompok'] ?? '',
            ],
        ]);

        return redirect()->route('anggota');
    }

    /**
     * Menampilkan form tambah anggota.
     */
    public function create()
    {
        return view('anggota.tambah', [
            'statuses' => StatusAnggota::orderBy('id')->get(),
            'kelompoks' => Kelompok::orderBy('nama_kelompok')->get(),
            'golongans' => GolonganPegawai::orderBy('id')->get(),
            'satuanKerjas' => SatuanKerja::orderBy(
                'nama_satuan_kerja'
            )->get(),
        ]);
    }

    /**
     * Menyimpan anggota baru dan membuat nomor anggota otomatis.
     */
    public function store(Request $request)
    {
        $request->merge([
            'gaji_perbulan' => $this->normalisasiNominal(
                $request->input('gaji_perbulan')
            ),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:75'],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'Tgl_Lahir' => ['nullable', 'date'],
            'nip_nbi' => ['required', 'string', 'max:50'],
            'id_status_anggota' => [
                'required',
                'exists:MD_STATUS_ANGGOTA,id',
            ],
            'id_kelompok' => [
                'required',
                'string',
                'max:5',
                'exists:MD_KELOMPOK,nama_kelompok',
            ],
            'id_golongan' => [
                'required',
                'exists:MD_GOLONGAN_PEGAWAI,id',
            ],
            'satuan_kerja' => [
                'required',
                'exists:MD_SATUAN_KERJA,nama_satuan_kerja',
            ],
            'alamat' => ['required', 'string', 'max:200'],
            'kota' => ['nullable', 'string', 'max:75'],
            'no_hp' => ['nullable', 'string', 'max:50'],
            'no_telp_rumah' => ['nullable', 'string', 'max:50'],
            'tgl_masuk_anggota' => ['required', 'date'],
            'gaji_perbulan' => ['nullable', 'numeric', 'min:0'],
            'apakah_wajib_bulanan' => [
                'nullable',
                Rule::in(['0', '1']),
            ],
            'faktur_sp_masuk' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $anggota = DB::transaction(function () use ($validated) {
            $status = StatusAnggota::where(
                'id',
                $validated['id_status_anggota']
            )->lockForUpdate()->firstOrFail();

            $kelompok = Kelompok::where(
                'nama_kelompok',
                $validated['id_kelompok']
            )->firstOrFail();

            $prefixStatus = trim((string) $status->kode_prefiks);
            $kodeKelompok = trim((string) $kelompok->nama_kelompok);

            if ($prefixStatus === '' || $kodeKelompok === '') {
                throw ValidationException::withMessages([
                    'id_kelompok' => 'Kode status atau kelompok belum tersedia.',
                ]);
            }

            $prefixNomor = $prefixStatus . '-' . $kodeKelompok . '-';

            $nomorSebelumnya = Anggota::where(
                'nomor_anggota',
                'like',
                $prefixNomor . '%'
            )->pluck('nomor_anggota');

            $nomorUrutTerbesar = 0;

            foreach ($nomorSebelumnya as $nomor) {
                if (preg_match(
                    '/^' . preg_quote($prefixNomor, '/') . '(\d+)$/',
                    (string) $nomor,
                    $matches
                )) {
                    $nomorUrutTerbesar = max(
                        $nomorUrutTerbesar,
                        (int) $matches[1]
                    );
                }
            }

            $nomorAnggota = $prefixNomor . str_pad(
                (string) ($nomorUrutTerbesar + 1),
                4,
                '0',
                STR_PAD_LEFT
            );

            if (strlen($nomorAnggota) > 15) {
                throw ValidationException::withMessages([
                    'id_kelompok' => 'Nomor anggota melebihi kapasitas kolom database.',
                ]);
            }

            $anggota = new Anggota();

            $anggota->nomor_anggota = $nomorAnggota;
            $anggota->nama_lengkap = $validated['nama_lengkap'];
            $anggota->jenis_kelamin = $validated['jenis_kelamin'] ?? '-';
            $anggota->Tgl_Lahir = $validated['Tgl_Lahir'] ?? null;
            $anggota->nip_nbi = $validated['nip_nbi'];
            $anggota->nip_baru = null;
            $anggota->id_status_anggota = $status->id;
            $anggota->id_kelompok = $kodeKelompok;
            $anggota->id_golongan = (string) $validated['id_golongan'];
            $anggota->satuan_kerja = $validated['satuan_kerja'];
            $anggota->alamat = $validated['alamat'];
            $anggota->kota = $validated['kota'] ?? null;
            $anggota->no_hp = $validated['no_hp'] ?? null;
            $anggota->no_telp_rumah = $validated['no_telp_rumah'] ?? null;
            $anggota->tgl_masuk_anggota = $validated['tgl_masuk_anggota'];
            $anggota->gaji_perbulan = $validated['gaji_perbulan'] ?? null;
            $anggota->bayar_simpanan_pokok = 100000;
            $anggota->nominal_simpanan_wajib = 50000;
            $anggota->apakah_wajib_bulanan =
                $validated['apakah_wajib_bulanan'] ?? 0;
            $anggota->faktur_sp_masuk = $validated['faktur_sp_masuk'] ?? null;
            $anggota->apakah_masih_aktif = 1;
            $anggota->apakah_bukan_anggota = 0;
            $anggota->keterangan = $validated['keterangan'] ?? null;

            $anggota->save();

            return $anggota;
        });

        return redirect()
            ->route('anggota')
            ->with(
                'success',
                'Anggota berhasil ditambahkan dengan nomor anggota '
                    . $anggota->nomor_anggota . '.'
            );
    }

    /**
     * Menampilkan form edit dengan data anggota yang tersimpan.
     */
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('Anggota.edit', [
            'anggota' => $anggota,
            'statuses' => StatusAnggota::orderBy('id')->get(),
            'kelompoks' => Kelompok::orderBy('nama_kelompok')->get(),
            'golongans' => GolonganPegawai::orderBy('id')->get(),
            'satuanKerjas' => SatuanKerja::orderBy(
                'nama_satuan_kerja'
            )->get(),
        ]);
    }

    /**
     * Memperbarui data anggota tanpa mengubah nomor anggota
     * dan nominal simpanan yang sudah tersimpan.
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->merge([
            'gaji_perbulan' => $this->normalisasiNominal(
                $request->input('gaji_perbulan')
            ),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:75'],
            'jenis_kelamin' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'Tgl_Lahir' => ['nullable', 'date'],
            'nip_nbi' => ['required', 'string', 'max:50'],
            'id_status_anggota' => [
                'required',
                'exists:MD_STATUS_ANGGOTA,id',
            ],
            'id_kelompok' => [
                'required',
                'string',
                'max:5',
                'exists:MD_KELOMPOK,nama_kelompok',
            ],
            'id_golongan' => [
                'required',
                'exists:MD_GOLONGAN_PEGAWAI,id',
            ],
            'satuan_kerja' => [
                'required',
                'exists:MD_SATUAN_KERJA,nama_satuan_kerja',
            ],
            'alamat' => ['required', 'string', 'max:200'],
            'kota' => ['nullable', 'string', 'max:75'],
            'no_hp' => ['nullable', 'string', 'max:50'],
            'no_telp_rumah' => ['nullable', 'string', 'max:50'],
            'tgl_masuk_anggota' => ['required', 'date'],
            'gaji_perbulan' => ['nullable', 'numeric', 'min:0'],
            'apakah_wajib_bulanan' => [
                'nullable',
                Rule::in(['0', '1']),
            ],
            'faktur_sp_masuk' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $anggota->nama_lengkap = $validated['nama_lengkap'];
        $anggota->jenis_kelamin = $validated['jenis_kelamin'] ?? '-';
        $anggota->Tgl_Lahir = $validated['Tgl_Lahir'] ?? null;
        $anggota->nip_nbi = $validated['nip_nbi'];
        $anggota->id_status_anggota = $validated['id_status_anggota'];
        $anggota->id_kelompok = $validated['id_kelompok'];
        $anggota->id_golongan = (string) $validated['id_golongan'];
        $anggota->satuan_kerja = $validated['satuan_kerja'];
        $anggota->alamat = $validated['alamat'];
        $anggota->kota = $validated['kota'] ?? null;
        $anggota->no_hp = $validated['no_hp'] ?? null;
        $anggota->no_telp_rumah = $validated['no_telp_rumah'] ?? null;
        $anggota->tgl_masuk_anggota = $validated['tgl_masuk_anggota'];
        $anggota->gaji_perbulan = $validated['gaji_perbulan'] ?? null;
        $anggota->apakah_wajib_bulanan =
            $validated['apakah_wajib_bulanan'] ?? 0;
        $anggota->faktur_sp_masuk = $validated['faktur_sp_masuk'] ?? null;
        $anggota->keterangan = $validated['keterangan'] ?? null;

        $anggota->save();

        return redirect()
            ->route('anggota.detail', $anggota->id)
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Mengubah input nominal berformat 1.000.000 menjadi 1000000.
     */
    private function normalisasiNominal($nilai)
    {
        if ($nilai === null || trim((string) $nilai) === '') {
            return null;
        }

        return preg_replace('/[^\d]/', '', (string) $nilai);
    }
}