@extends('layouts.app')

@section('title', 'Tambah Pinjaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pinjaman.css') }}">
@endpush

@section('content')
<div class="pinjaman-page">

    <div class="pinjaman-page-header">
        <div>
            <h1>Tambah Pinjaman</h1>
            <div class="pinjaman-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('pinjaman.index') }}">Pinjaman</a>
                <span>&rsaquo;</span>
                <span>Tambah Pinjaman</span>
            </div>
        </div>
    </div>

    <div class="pinjaman-form-card">

        @if ($errors->any())
            <div class="pinjaman-alert pinjaman-alert-error">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('pinjaman.store') }}"
            method="POST"
            id="formPinjaman"
            data-search-url="{{ route('pinjaman.cari-anggota') }}">

            @csrf

            <section class="pinjaman-form-section">
                <h2>Informasi Anggota</h2>

                <div class="pinjaman-form-group">
                    <label for="cari_anggota">
                        Anggota <span class="required">*</span>
                    </label>

                    <input
                        type="search"
                        id="cari_anggota"
                        placeholder="Cari nomor atau nama anggota..."
                        autocomplete="off">

                    <input
                        type="hidden"
                        name="id_anggota"
                        id="id_anggota"
                        value="{{ old('id_anggota') }}">

                    <div id="hasilAnggota" class="pinjaman-search-results"></div>

                    <div id="anggotaTerpilih" class="pinjaman-selected-member">
                        <span id="anggotaTerpilihNama"></span>
                        <button type="button" id="hapusAnggota">Ganti pilihan</button>
                    </div>

                    <small>Pilih anggota aktif berdasarkan nomor atau nama anggota.</small>
                </div>
            </section>

            <section class="pinjaman-form-section">
                <h2>Informasi Pinjaman</h2>

                <div class="pinjaman-form-grid">

                    <div class="pinjaman-form-group">
                        <label for="nomor_pinjaman">
                            Nomor Pinjaman <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="nomor_pinjaman"
                            id="nomor_pinjaman"
                            value="{{ old('nomor_pinjaman') }}"
                            placeholder="Masukkan nomor pinjaman"
                            required>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="kode_pinjaman">
                            Kode Pinjaman <span class="required">*</span>
                        </label>
                        <select name="kode_pinjaman" id="kode_pinjaman" required>
                            <option value="">Pilih kode pinjaman</option>
                            <option value="BANK" @selected(old('kode_pinjaman') === 'BANK')>BANK</option>
                            <option value="BARANG" @selected(old('kode_pinjaman') === 'BARANG')>BARANG</option>
                            <option value="BAYAR SENDIRI" @selected(old('kode_pinjaman') === 'BAYAR SENDIRI')>BAYAR SENDIRI</option>
                            <option value="REMUNERASI" @selected(old('kode_pinjaman') === 'REMUNERASI')>REMUNERASI</option>
                            <option value="UANG" @selected(old('kode_pinjaman') === 'UANG')>UANG</option>
                        </select>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="nama_pinjaman">
                            Nama Pinjaman <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_pinjaman"
                            id="nama_pinjaman"
                            value="{{ old('nama_pinjaman') }}"
                            placeholder="Masukkan nama pinjaman"
                            required>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="tanggal_pengajuan">
                            Tanggal Pengajuan <span class="required">*</span>
                        </label>
                        <input
                            type="date"
                            name="tanggal_pengajuan"
                            id="tanggal_pengajuan"
                            value="{{ old('tanggal_pengajuan') }}"
                            required>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="tanggal_pencairan">
                            Tanggal Pencairan <span class="required">*</span>
                        </label>
                        <input
                            type="date"
                            name="tanggal_pencairan"
                            id="tanggal_pencairan"
                            value="{{ old('tanggal_pencairan') }}"
                            required>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="nominal_pinjaman">
                            Nominal Pinjaman <span class="required">*</span>
                        </label>
                        <div class="pinjaman-input-prefix">
                            <span>Rp</span>
                            <input
                                type="number"
                                name="nominal_pinjaman"
                                id="nominal_pinjaman"
                                value="{{ old('nominal_pinjaman') }}"
                                min="1"
                                step="0.01"
                                placeholder="0"
                                required>
                        </div>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="jumlah_angsuran">
                            Jumlah Angsuran (Bulan) <span class="required">*</span>
                        </label>
                        <input
                            type="number"
                            name="jumlah_angsuran"
                            id="jumlah_angsuran"
                            value="{{ old('jumlah_angsuran') }}"
                            min="1"
                            step="1"
                            placeholder="Masukkan jumlah bulan"
                            required>
                    </div>

                    <div class="pinjaman-form-group">
                        <label for="nominal_angsuran_preview">
                            Estimasi Angsuran per Bulan
                        </label>
                        <div class="pinjaman-input-prefix">
                            <span>Rp</span>
                            <input
                                type="text"
                                id="nominal_angsuran_preview"
                                value="0"
                                readonly>
                        </div>
                        <small>Nominal dihitung otomatis dari jumlah pinjaman dan angsuran.</small>
                    </div>

                    <div class="pinjaman-form-group pinjaman-form-full">
                        <label for="keterangan">Keterangan</label>
                        <textarea
                            name="keterangan"
                            id="keterangan"
                            rows="3"
                            placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>
                    </div>

                </div>
            </section>

            <section class="pinjaman-form-section">
                <h2>Jadwal Angsuran</h2>

                <p class="pinjaman-schedule-note">
                    Jadwal dibuat otomatis setiap bulan, dimulai satu bulan setelah tanggal pencairan.
                </p>

                <div class="pinjaman-table-wrapper">
                    <table class="pinjaman-table">
                        <thead>
                            <tr>
                                <th>Angsuran Ke-</th>
                                <th>Tanggal Jatuh Tempo</th>
                                <th>Nominal Angsuran</th>
                            </tr>
                        </thead>
                        <tbody id="previewJadwal">
                            <tr>
                                <td colspan="3" class="pinjaman-empty">
                                    Isi tanggal pencairan, nominal pinjaman, dan jumlah angsuran untuk melihat jadwal.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="pinjaman-form-actions">
                <a href="{{ route('pinjaman.index') }}" class="btn-batal-pinjaman">
                    Batal
                </a>

                <button type="submit" class="btn-simpan-pinjaman">
                    Simpan Pinjaman
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPinjaman');
    const searchUrl = form.dataset.searchUrl;

    const searchInput = document.getElementById('cari_anggota');
    const resultBox = document.getElementById('hasilAnggota');
    const selectedBox = document.getElementById('anggotaTerpilih');
    const selectedId = document.getElementById('id_anggota');
    const selectedName = document.getElementById('anggotaTerpilihNama');
    const removeButton = document.getElementById('hapusAnggota');

    const nominalInput = document.getElementById('nominal_pinjaman');
    const jumlahInput = document.getElementById('jumlah_angsuran');
    const tanggalInput = document.getElementById('tanggal_pencairan');
    const previewInput = document.getElementById('nominal_angsuran_preview');
    const jadwalBody = document.getElementById('previewJadwal');

    let searchTimer;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        const keyword = searchInput.value.trim();

        selectedId.value = '';
        selectedBox.classList.remove('show');
        resultBox.innerHTML = '';

        if (keyword.length < 2) return;

        searchTimer = setTimeout(async function () {
            try {
                const response = await fetch(
                    searchUrl + '?search=' + encodeURIComponent(keyword),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Gagal mengambil data anggota.');
                }

                const data = await response.json();
                resultBox.innerHTML = '';

                if (data.length === 0) {
                    resultBox.innerHTML =
                        '<div class="pinjaman-search-empty">Anggota tidak ditemukan.</div>';
                    return;
                }

                data.forEach(function (anggota) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'pinjaman-search-item';
                    button.textContent =
                        anggota.nomor_anggota + ' - ' + anggota.nama_lengkap;

                    button.addEventListener('click', function () {
                        selectedId.value = anggota.id;
                        selectedName.textContent =
                            anggota.nomor_anggota + ' - ' + anggota.nama_lengkap;

                        selectedBox.classList.add('show');
                        resultBox.innerHTML = '';
                        searchInput.value = '';
                    });

                    resultBox.appendChild(button);
                });
            } catch (error) {
                resultBox.textContent = 'Gagal memuat data anggota.';
            }
        }, 350);
    });

    removeButton.addEventListener('click', function () {
        selectedId.value = '';
        selectedName.textContent = '';
        selectedBox.classList.remove('show');
        searchInput.focus();
    });

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 2
        }).format(value);
    }

    function formatTanggal(date) {
        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(date);
    }

    function buatJadwal() {
        const nominal = Number(nominalInput.value);
        const jumlah = Number(jumlahInput.value);
        const tanggal = tanggalInput.value;

        jadwalBody.innerHTML = '';

        if (
            !nominal ||
            nominal <= 0 ||
            !jumlah ||
            jumlah < 1 ||
            !Number.isInteger(jumlah) ||
            !tanggal
        ) {
            previewInput.value = '0';

            jadwalBody.innerHTML =
                '<tr><td colspan="3" class="pinjaman-empty">Isi tanggal pencairan, nominal pinjaman, dan jumlah angsuran untuk melihat jadwal.</td></tr>';

            return;
        }

        const totalSen = Math.round(nominal * 100);
        const nominalDasar = Math.floor(totalSen / jumlah);
        const sisa = totalSen % jumlah;

        previewInput.value = formatRupiah(nominalDasar / 100);

        const [year, month, day] = tanggal.split('-').map(Number);

        for (let i = 1; i <= jumlah; i++) {
            const dueDate = new Date(year, month - 1 + i, 1);

            const lastDay = new Date(
                dueDate.getFullYear(),
                dueDate.getMonth() + 1,
                0
            ).getDate();

            dueDate.setDate(Math.min(day, lastDay));

            const amount = nominalDasar +
                (i === jumlah ? sisa : 0);

            const row = document.createElement('tr');

            const numberCell = document.createElement('td');
            numberCell.textContent = i;

            const dateCell = document.createElement('td');
            dateCell.textContent = formatTanggal(dueDate);

            const amountCell = document.createElement('td');
            amountCell.textContent = 'Rp ' + formatRupiah(amount / 100);

            row.append(numberCell, dateCell, amountCell);
            jadwalBody.appendChild(row);
        }
    }

    nominalInput.addEventListener('input', buatJadwal);
    jumlahInput.addEventListener('input', buatJadwal);
    tanggalInput.addEventListener('change', buatJadwal);

    buatJadwal();
});
</script>
@endsection