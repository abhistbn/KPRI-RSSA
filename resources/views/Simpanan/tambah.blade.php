@extends('layouts.app')

@section('title', 'Tambah Simpanan')

@section('content')
<div class="simpanan-page tambah-simpanan-page">

    <div class="simpanan-page-header">
        <div>
            <h1>Tambah Simpanan</h1>
            <div class="simpanan-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>›</span>
                <a href="{{ route('simpanan.index') }}">Simpanan</a>
                <span>›</span>
                <span>Tambah Simpanan</span>
            </div>
        </div>
    </div>

    <form
        id="formTambahSimpanan"
        action="{{ route('simpanan.store') }}"
        method="POST">
        @csrf

        <input type="hidden" name="id_anggota" id="id_anggota">

        @if ($errors->any())
        <div class="simpanan-alert-error">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('error'))
        <div class="simpanan-alert-error">
            {{ session('error') }}
        </div>
        @endif

        <div class="tambah-simpanan-layout">

            <div class="tambah-simpanan-main">

                <section class="simpanan-form-card data-pribadi-card">
                    <h2 class="simpanan-section-title">Data Pribadi</h2>

                    <div class="anggota-search-wrapper">
                        <input
                            type="search"
                            id="cariAnggota"
                            placeholder="Cari nomor atau nama anggota..."
                            autocomplete="off"
                            aria-label="Cari nomor atau nama anggota">

                        <div id="hasilPencarianAnggota" class="hasil-pencarian-anggota"></div>
                    </div>

                    <div id="anggotaTerpilih" class="anggota-terpilih" hidden>
                        <div>
                            <strong id="anggotaNama"></strong>
                            <p>
                                No. Anggota:
                                <span id="anggotaNomor"></span>
                                <span class="anggota-pemisah">|</span>
                                NIP/NBI:
                                <span id="anggotaNip"></span>
                            </p>
                        </div>

                        <button type="button" id="btnGantiAnggota" class="btn-ganti-anggota">
                            Ganti Anggota
                        </button>
                    </div>

                    <p id="pesanAnggota" class="pesan-anggota" aria-live="polite">
                        Cari dan pilih anggota terlebih dahulu.
                    </p>
                </section>

                <section class="simpanan-form-card detail-simpanan-card">
                    <h2 class="simpanan-section-title">Detail Simpanan</h2>

                    <div class="detail-simpanan-grid">
                        <div class="detail-simpanan-fields">

                            <div class="simpanan-field-row">
                                <label for="jenis_simpanan">
                                    Jenis Simpanan <span class="required">*</span>
                                </label>

                                <select name="jenis_simpanan" id="jenis_simpanan" required>
                                    <option value="">Pilih jenis simpanan</option>
                                    <option value="wajib" @selected(old('jenis_simpanan')==='wajib' )>Simpanan Wajib</option>
                                    <option value="pokok" @selected(old('jenis_simpanan')==='pokok' )>Simpanan Pokok</option>
                                    <option value="sukarela" @selected(old('jenis_simpanan')==='sukarela' )>Simpanan Sukarela</option>
                                    <option value="berjangka" @selected(old('jenis_simpanan')==='berjangka' )>Simpanan Berjangka</option>
                                </select>
                            </div>

                            <div class="simpanan-field-row">
                                <label for="nominal">
                                    Nominal <span class="required">*</span>
                                </label>

                                <div class="nominal-input-wrapper">
                                    <span>Rp</span>
                                    <input
                                        <input
                                        type="number"
                                        name="nominal"
                                        id="nominal"
                                        min="1"
                                        step="1"
                                        value="{{ old('nominal') }}"
                                        placeholder="Masukkan nominal"
                                        required>
                                </div>
                            </div>

                            <div class="simpanan-field-row">
                                <label for="tanggal_transaksi">
                                    Tanggal Transaksi <span class="required">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="tanggal_transaksi"
                                    id="tanggal_transaksi"
                                    required>
                            </div>

                            <div class="simpanan-field-row">
                                <label for="bukti_transaksi">
                                    No. Bukti Transaksi <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="bukti_transaksi"
                                    id="bukti_transaksi"
                                    maxlength="50"
                                    placeholder="Masukkan teks"
                                    required>
                            </div>

                            <div class="simpanan-field-row">
                                <label for="keterangan">Keterangan</label>

                                <div class="keterangan-wrapper">
                                    <textarea
                                        name="keterangan"
                                        id="keterangan"
                                        maxlength="200"
                                        rows="3"
                                        placeholder="Masukkan teks"></textarea>
                                    <span id="jumlahKarakter">0/200</span>
                                </div>
                            </div>
                        </div>

                        <div id="fieldSimpananWajib" class="detail-simpanan-fields field-simpanan-wajib" hidden>

                            <div class="simpanan-field-row">
                                <label for="periode_bayar">
                                    Periode Bayar <span class="required">*</span>
                                </label>

                                <input
                                    type="month"
                                    name="periode_bayar"
                                    id="periode_bayar"
                                    disabled>
                            </div>

                            <div class="simpanan-field-row">
                                <label for="jumlah_bulan">
                                    Jumlah Bulan <span class="required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="jumlah_bulan"
                                    id="jumlah_bulan"
                                    min="1"
                                    step="1"
                                    value="1"
                                    disabled>
                            </div>
                        </div>

                    </div>
                </section>

                <div class="tambah-simpanan-actions">
                    <a href="{{ route('simpanan.index') }}" class="btn-kembali-simpanan">
                        Kembali
                    </a>

                    <button type="submit" class="btn-simpan-simpanan" disabled>
                        Simpan Simpanan
                    </button>
                </div>
            </div>

            <aside class="simpanan-form-card saldo-anggota-card">
                <h2 class="simpanan-section-title">Saldo Simpanan Anggota</h2>

                <p class="saldo-belum-dipilih">
                    Pilih anggota untuk melihat informasi saldo.
                </p>

                <div id="saldoAnggota" hidden>
                    <p class="saldo-belum-dipilih">
                        Rincian saldo belum tersedia dari pemetaan transaksi database.
                    </p>
                </div>
            </aside>

        </div>
    </form>
</div>

<style>
    .tambah-simpanan-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.8fr) minmax(280px, 1fr);
        gap: 10px;
        align-items: start;
    }

    .tambah-simpanan-main {
        min-width: 0;
    }

    .simpanan-form-card {
        background: var(--color-card, #fafafa);
        border-radius: 9px;
        padding: 20px;
        margin-bottom: 10px;
        box-shadow: 0 2px 5px rgba(25, 45, 55, 0.08);
    }

    .simpanan-section-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--color-text-primary, #263238);
        border-left: 2px solid #168c73;
        padding-left: 10px;
        margin: 0 0 20px;
    }

    .anggota-search-wrapper {
        position: relative;
        margin: 0 2px 18px;
    }

    .anggota-search-wrapper input,
    .simpanan-field-row input,
    .simpanan-field-row select,
    .simpanan-field-row textarea,
    .nominal-input-wrapper {
        box-sizing: border-box;
        width: 100%;
        border: 1px solid #dfe3e8;
        border-radius: 7px;
        background: #fafafa;
        color: var(--color-text-primary, #263238);
        font: inherit;
    }

    .anggota-search-wrapper input {
        padding: 11px 14px;
    }

    .hasil-pencarian-anggota {
        position: absolute;
        z-index: 10;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #dfe3e8;
        border-radius: 7px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        max-height: 240px;
        overflow-y: auto;
    }

    .hasil-pencarian-anggota:empty {
        display: none;
    }

    .hasil-anggota-item {
        display: block;
        width: 100%;
        padding: 11px 14px;
        text-align: left;
        background: #fff;
        border: 0;
        cursor: pointer;
        color: #263238;
    }

    .hasil-anggota-item:hover {
        background: #e7f4ef;
    }

    .hasil-anggota-item strong,
    .hasil-anggota-item span {
        display: block;
    }

    .hasil-anggota-item span {
        font-size: 12px;
        color: #6b7280;
        margin-top: 3px;
    }

    .anggota-terpilih {
        background: #e7f4ef;
        border-radius: 8px;
        padding: 14px 16px;
        margin: 0 2px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .anggota-terpilih[hidden],
    .field-simpanan-wajib[hidden],
    #saldoAnggota[hidden] {
        display: none;
    }

    .anggota-terpilih strong {
        color: #111827;
    }

    .anggota-terpilih p {
        margin: 7px 0 0;
        font-size: 13px;
        color: #6b7280;
    }

    .anggota-pemisah {
        padding: 0 7px;
    }

    .btn-ganti-anggota,
    .btn-kembali-simpanan {
        border: 1px solid #08765f;
        color: #08765f;
        background: transparent;
        border-radius: 7px;
        padding: 9px 13px;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        white-space: nowrap;
    }

    .pesan-anggota {
        margin: 0 2px;
        color: #6b7280;
        font-size: 13px;
    }

    .pesan-anggota:empty {
        display: none;
    }

    .detail-simpanan-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
    }

    .detail-simpanan-fields {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .simpanan-field-row {
        display: grid;
        grid-template-columns: 150px minmax(0, 1fr);
        gap: 14px;
        align-items: start;
    }

    .simpanan-field-row>label {
        font-size: 13px;
        color: #111;
        padding-top: 10px;
    }

    .required {
        color: #e53935;
    }

    .simpanan-field-row input,
    .simpanan-field-row select {
        min-height: 36px;
        padding: 8px 12px;
    }

    .simpanan-field-row select:focus,
    .simpanan-field-row input:focus,
    .simpanan-field-row textarea:focus,
    .anggota-search-wrapper input:focus {
        outline: none;
        border-color: #168c73;
    }

    .nominal-input-wrapper {
        display: flex;
        overflow: hidden;
    }

    .nominal-input-wrapper>span {
        display: flex;
        align-items: center;
        padding: 0 14px;
        background: #e6e8ec;
        color: #6b7280;
    }

    .nominal-input-wrapper input {
        border: 0;
        border-radius: 0;
    }

    .simpanan-field-row textarea {
        padding: 10px 12px;
        resize: vertical;
        min-height: 76px;
    }

    .keterangan-wrapper {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .keterangan-wrapper>span {
        text-align: right;
        font-size: 12px;
        color: #6b7280;
    }

    .saldo-belum-dipilih {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.6;
    }

    .tambah-simpanan-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px 0;
    }

    .btn-kembali-simpanan,
    .btn-simpan-simpanan {
        min-width: 120px;
        padding: 11px 24px;
        font: inherit;
        cursor: pointer;
    }

    .btn-simpan-simpanan {
        background: #0f6b57;
        border: 1px solid #0f6b57;
        color: #fff;
        border-radius: 14px;
    }

    .btn-simpan-simpanan:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    @media (min-width: 1100px) {
        .detail-simpanan-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .field-simpanan-wajib {
            margin-top: 0;
        }
    }

    @media (max-width: 900px) {
        .tambah-simpanan-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .saldo-anggota-card {
            grid-row: 2;
        }
    }

    @media (max-width: 600px) {
        .simpanan-form-card {
            padding: 15px;
        }

        .simpanan-field-row {
            grid-template-columns: minmax(0, 1fr);
            gap: 6px;
        }

        .simpanan-field-row>label {
            padding-top: 0;
        }

        .anggota-terpilih {
            align-items: flex-start;
            flex-direction: column;
        }

        .tambah-simpanan-actions {
            padding: 8px 0;
            gap: 12px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('cariAnggota');
        const resultsBox = document.getElementById('hasilPencarianAnggota');
        const selectedBox = document.getElementById('anggotaTerpilih');
        const selectedId = document.getElementById('id_anggota');
        const message = document.getElementById('pesanAnggota');
        const changeButton = document.getElementById('btnGantiAnggota');
        const typeSelect = document.getElementById('jenis_simpanan');
        const mandatoryFields = document.getElementById('fieldSimpananWajib');
        const periodInput = document.getElementById('periode_bayar');
        const monthInput = document.getElementById('jumlah_bulan');
        const noteInput = document.getElementById('keterangan');
        const noteCounter = document.getElementById('jumlahKarakter');
        const saveButton = document.querySelector('.btn-simpan-simpanan');

        const searchUrl = "{{ route('simpanan.cari-anggota') }}";
        let searchTimer = null;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }

        function clearSelectedMember() {
            selectedId.value = '';
            selectedBox.hidden = true;
            searchInput.value = '';
            searchInput.hidden = false;
            resultsBox.innerHTML = '';
            message.textContent = 'Cari dan pilih anggota terlebih dahulu.';
            saveButton.disabled = true;
        }

        function selectMember(member) {
            selectedId.value = member.id;
            document.getElementById('anggotaNama').textContent = member.nama_lengkap || '-';
            document.getElementById('anggotaNomor').textContent = member.nomor_anggota || '-';
            document.getElementById('anggotaNip').textContent = member.nip_nbi || '-';

            selectedBox.hidden = false;
            searchInput.hidden = true;
            resultsBox.innerHTML = '';
            message.textContent = '';
            saveButton.disabled = false;
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);

            const keyword = searchInput.value.trim();

            if (keyword.length < 2) {
                resultsBox.innerHTML = '';
                return;
            }

            searchTimer = setTimeout(async function() {
                resultsBox.innerHTML = '<div class="hasil-anggota-item">Mencari anggota...</div>';

                try {
                    const response = await fetch(
                        searchUrl + '?search=' + encodeURIComponent(keyword), {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Pencarian anggota gagal.');
                    }

                    const members = await response.json();
                    resultsBox.innerHTML = '';

                    if (members.length === 0) {
                        resultsBox.innerHTML =
                            '<div class="hasil-anggota-item">Anggota tidak ditemukan.</div>';
                        return;
                    }

                    members.forEach(function(member) {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'hasil-anggota-item';

                        button.innerHTML =
                            '<strong>' + escapeHtml(member.nama_lengkap || '-') + '</strong>' +
                            '<span>No. Anggota: ' + escapeHtml(member.nomor_anggota || '-') +
                            ' | NIP/NBI: ' + escapeHtml(member.nip_nbi || '-') + '</span>';

                        button.addEventListener('click', function() {
                            selectMember(member);
                        });

                        resultsBox.appendChild(button);
                    });
                } catch (error) {
                    resultsBox.innerHTML =
                        '<div class="hasil-anggota-item">Terjadi kesalahan saat mencari anggota.</div>';
                }
            }, 300);
        });

        changeButton.addEventListener('click', clearSelectedMember);

        typeSelect.addEventListener('change', function() {
            const isMandatory = typeSelect.value === 'wajib';

            mandatoryFields.hidden = !isMandatory;
            periodInput.disabled = !isMandatory;
            monthInput.disabled = !isMandatory;
            periodInput.required = isMandatory;
            monthInput.required = isMandatory;
        });

        noteInput.addEventListener('input', function() {
            noteCounter.textContent = noteInput.value.length + '/200';
        });

        document.addEventListener('click', function(event) {
            if (
                !searchInput.contains(event.target) &&
                !resultsBox.contains(event.target)
            ) {
                resultsBox.innerHTML = '';
            }
        });

        document.getElementById('formTambahSimpanan').addEventListener('submit', function(event) {
            if (!selectedId.value) {
                event.preventDefault();
                message.textContent = 'Pilih anggota terlebih dahulu.';
                return;
            }

            saveButton.disabled = true;
            saveButton.textContent = 'Menyimpan...';
        });
    });
</script>
@endsection