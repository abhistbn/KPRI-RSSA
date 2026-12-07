@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tambah-anggota.css') }}">
@endpush

@section('content')
<div class="tambah-anggota-page">
    <div class="tambah-anggota-heading">
        <h1>Edit Data Anggota</h1>

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('anggota') }}">Anggota</a>
            <span>›</span>
            <span>Edit Data Anggota</span>
        </nav>
    </div>

    @if ($errors->any())
        <div class="form-alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
        @csrf
        @method('PUT')

        <section class="form-section">
            <h2>Data Pribadi</h2>

            <div class="form-grid">
                <div class="form-field">
                    <label>No. Anggota</label>
                    <input
                        type="text"
                        value="{{ $anggota->nomor_anggota }}"
                        readonly
                    >
                    <small>Nomor anggota tidak dapat diubah.</small>
                </div>

                <div class="form-field">
                    <label for="nip_nbi">
                        NIP / NBI <span class="required-mark">*</span>
                    </label>
                    <input
                        id="nip_nbi"
                        name="nip_nbi"
                        value="{{ old('nip_nbi', $anggota->nip_nbi) }}"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="nama_lengkap">
                        Nama Lengkap <span class="required-mark">*</span>
                    </label>
                    <input
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap', $anggota->nama_lengkap) }}"
                        maxlength="75"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="no_hp">No. Telp / HP</label>
                    <input
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp', $anggota->no_hp) }}"
                        maxlength="50"
                    >
                </div>

                <div class="form-field">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin">
                        <option value="">Pilih jenis kelamin</option>
                        <option
                            value="Laki-laki"
                            @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'Laki-laki')
                        >
                            Laki-laki
                        </option>
                        <option
                            value="Perempuan"
                            @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'Perempuan')
                        >
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="kota">Kota</label>
                    <input
                        id="kota"
                        name="kota"
                        value="{{ old('kota', $anggota->kota) }}"
                        maxlength="75"
                    >
                </div>

                <div class="form-field">
                    <label for="Tgl_Lahir">Tanggal Lahir</label>
                    <input
                        id="Tgl_Lahir"
                        name="Tgl_Lahir"
                        type="date"
                        value="{{ old('Tgl_Lahir', $anggota->Tgl_Lahir ? \Carbon\Carbon::parse($anggota->Tgl_Lahir)->format('Y-m-d') : '') }}"
                    >
                </div>

                <div class="form-field field-alamat">
                    <label for="alamat">
                        Alamat <span class="required-mark">*</span>
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        maxlength="200"
                        required
                    >{{ old('alamat', $anggota->alamat) }}</textarea>
                </div>
            </div>
        </section>

        <div class="form-columns">
            <div class="form-column">
                <section class="form-section">
                    <h2>Data Kepegawaian</h2>

                    <div class="form-field">
                        <label for="id_golongan">
                            Golongan PNS <span class="required-mark">*</span>
                        </label>
                        <select id="id_golongan" name="id_golongan" required>
                            <option value="">Pilih golongan PNS</option>
                            @foreach ($golongans as $golongan)
                                <option
                                    value="{{ $golongan->id }}"
                                    @selected(
                                        old('id_golongan', $anggota->id_golongan) !== null &&
                                        (string) old('id_golongan', $anggota->id_golongan) === (string) $golongan->id
                                    )
                                >
                                    {{ $golongan->golongan_pegawai }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="satuan_kerja">
                            Satuan Kerja <span class="required-mark">*</span>
                        </label>
                        <select id="satuan_kerja" name="satuan_kerja" required>
                            <option value="">Pilih satuan kerja</option>
                            @foreach ($satuanKerjas as $satuanKerja)
                                <option
                                    value="{{ $satuanKerja->nama_satuan_kerja }}"
                                    @selected(old('satuan_kerja', $anggota->satuan_kerja) === $satuanKerja->nama_satuan_kerja)
                                >
                                    {{ $satuanKerja->nama_satuan_kerja }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="id_kelompok">
                            Kelompok <span class="required-mark">*</span>
                        </label>
                        <select id="id_kelompok" name="id_kelompok" required>
                            <option value="">Pilih kelompok</option>
                            @foreach ($kelompoks as $kelompok)
                                <option
                                    value="{{ $kelompok->nama_kelompok }}"
                                    @selected(old('id_kelompok', $anggota->id_kelompok) === $kelompok->nama_kelompok)
                                >
                                    {{ $kelompok->nama_kelompok }}
                                    @if ($kelompok->keterangan)
                                        - {{ $kelompok->keterangan }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="gaji_perbulan">Gaji Per Bulan</label>
                        <div class="currency-input-wrapper">
                            <span class="currency-prefix">Rp</span>
                            <input
                                id="gaji_perbulan"
                                name="gaji_perbulan"
                                class="currency-input"
                                inputmode="numeric"
                                value="{{ old('gaji_perbulan', $anggota->gaji_perbulan !== null ? number_format((float) $anggota->gaji_perbulan, 0, ',', '.') : '') }}"
                                autocomplete="off"
                            >
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h2>Keanggotaan</h2>

                    <div class="form-field">
                        <label for="id_status_anggota">
                            Status Anggota <span class="required-mark">*</span>
                        </label>
                        <select id="id_status_anggota" name="id_status_anggota" required>
                            <option value="">Pilih status anggota</option>
                            @foreach ($statuses as $status)
                                <option
                                    value="{{ $status->id }}"
                                    @selected((string) old('id_status_anggota', $anggota->id_status_anggota) === (string) $status->id)
                                >
                                    {{ $status->status_anggota }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-field">
                        <label>Status Keanggotaan</label>
                        <input
                            type="text"
                            value="{{ $anggota->apakah_masih_aktif ? 'Aktif' : 'Nonaktif' }}"
                            readonly
                        >
                        <small>Status aktif/nonaktif tidak diubah melalui form ini.</small>
                    </div>

                    <div class="form-field">
                        <label for="tgl_masuk_anggota">
                            Tanggal Masuk Anggota <span class="required-mark">*</span>
                        </label>
                        <input
                            id="tgl_masuk_anggota"
                            name="tgl_masuk_anggota"
                            type="date"
                            value="{{ old('tgl_masuk_anggota', $anggota->tgl_masuk_anggota ? \Carbon\Carbon::parse($anggota->tgl_masuk_anggota)->format('Y-m-d') : '') }}"
                            required
                        >
                    </div>
                </section>
            </div>

            <div class="form-column">
                <section class="form-section">
                    <h2>Simpanan Awal Keanggotaan</h2>

                    <div class="info-box">
                        <span class="info-icon">i</span>
                        <span>
                            Nominal simpanan awal ditampilkan dari data yang tersimpan.
                            Perubahan nominal dilakukan melalui proses simpanan.
                        </span>
                    </div>

                    <div class="form-field">
                        <label>Simpanan Pokok</label>
                        <div class="currency-input-wrapper">
                            <span class="currency-prefix">Rp</span>
                            <input
                                class="currency-input"
                                value="{{ number_format((float) $anggota->bayar_simpanan_pokok, 0, ',', '.') }}"
                                readonly
                            >
                        </div>
                    </div>

                    <div class="form-field">
                        <label>Simpanan Wajib</label>
                        <div class="currency-input-wrapper">
                            <span class="currency-prefix">Rp</span>
                            <input
                                class="currency-input"
                                value="{{ number_format((float) $anggota->nominal_simpanan_wajib, 0, ',', '.') }}"
                                readonly
                            >
                        </div>
                    </div>

                    <label class="deduction-option">
                        <input
                            type="checkbox"
                            name="apakah_wajib_bulanan"
                            value="1"
                            @checked(old('apakah_wajib_bulanan', $anggota->apakah_wajib_bulanan) == '1')
                        >
                        <span class="custom-check"></span>
                        <span>Pembayaran simpanan wajib melalui potongan</span>
                    </label>

                    <div class="form-field">
                        <label for="faktur_sp_masuk">No. Bukti</label>
                        <input
                            id="faktur_sp_masuk"
                            name="faktur_sp_masuk"
                            value="{{ old('faktur_sp_masuk', $anggota->faktur_sp_masuk) }}"
                            maxlength="50"
                        >
                    </div>
                </section>

                <div class="form-actions">
                    <a
                        href="{{ route('anggota.detail', $anggota->id) }}"
                        class="btn-batal"
                    >
                        Batal
                    </a>
                    <button type="submit" class="btn-simpan">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.currency-input:not([readonly])').forEach(function (input) {
        function formatRupiah(value) {
            const digits = value.replace(/\D/g, '');

            if (!digits) {
                return '';
            }

            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        input.value = formatRupiah(input.value);

        input.addEventListener('input', function () {
            input.value = formatRupiah(input.value);
            input.setSelectionRange(input.value.length, input.value.length);
        });

        if (input.form) {
            input.form.addEventListener('submit', function () {
                input.value = input.value.replace(/\./g, '');
            });
        }
    });
});
</script>
@endpush