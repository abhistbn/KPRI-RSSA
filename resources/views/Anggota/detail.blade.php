
@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/detail-anggota.css') }}">
@endpush

@section('title', 'Detail Anggota')

@section('content')
<div class="detail-anggota-page">

    <div class="detail-page-header">
        <h1>Detail Anggota</h1>

        <div class="detail-breadcrumb">
            <a href="{{ route('anggota') }}">Anggota</a>
            <span>&rsaquo;</span>
            <span>Detail Anggota</span>
        </div>
    </div>

    <div class="detail-page-actions">
        <button type="button" class="btn-penutupan-anggota"
            onclick="bukaModalPenutupan()">
            Penutupan Keanggotaan
        </button>

        <a href="{{ route('anggota.edit', $anggota->id) }}"
            class="btn-edit-anggota">
            Edit Data
        </a>
    </div>

    <section class="detail-identitas-card">
        <div class="detail-identitas-top">
            <h2>{{ $anggota->nama_lengkap ?: '-' }}</h2>

            <span class="detail-status-badge {{ $anggota->apakah_masih_aktif ? 'status-aktif' : 'status-nonaktif' }}">
                {{ $anggota->apakah_masih_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <div class="detail-identitas-info">
            <span>No. Anggota: {{ $anggota->nomor_anggota ?: '-' }}</span>
            <span class="detail-info-separator">|</span>
            <span>NIP/NBI: {{ $anggota->nip_nbi ?: ($anggota->nip_baru ?: '-') }}</span>
        </div>

        <div class="detail-tanggal-daftar">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2" />
                <path d="M7 3v4M17 3v4M3 10h18" />
            </svg>
            <span>
                Tanggal Daftar:
                {{ $anggota->tgl_masuk_anggota
                    ? \Carbon\Carbon::parse($anggota->tgl_masuk_anggota)->translatedFormat('d F Y')
                    : '-' }}
            </span>
        </div>
    </section>

    <nav class="detail-tabs" aria-label="Detail anggota">
        <button type="button" class="detail-tab active" data-tab="data-anggota">
            Data Anggota
        </button>
        <button type="button" class="detail-tab" data-tab="rekening">
            Rekening
        </button>
        <button type="button" class="detail-tab" data-tab="simpanan">
            Simpanan
        </button>
        <button type="button" class="detail-tab" data-tab="pinjaman">
            Pinjaman
        </button>
        <button type="button" class="detail-tab" data-tab="transaksi">
            Transaksi
        </button>
    </nav>

    {{-- TAB DATA ANGGOTA --}}
    <div class="detail-tab-content active" id="tab-data-anggota">
        <div class="detail-content-grid">

            <div class="detail-main-column">
                <section class="detail-card">
                    <h3 class="detail-card-title">Data Pribadi</h3>

                    <div class="detail-personal-grid">
                        <div class="detail-data-row">
                            <span>Nama Lengkap</span><span>:</span>
                            <span>{{ $anggota->nama_lengkap ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Alamat</span><span>:</span>
                            <span>{{ $anggota->alamat ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>No. KTP</span><span>:</span>
                            <span>{{ $anggota->no_ktp ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Kota</span><span>:</span>
                            <span>{{ $anggota->kota ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>NIP/NBI</span><span>:</span>
                            <span>{{ $anggota->nip_nbi ?: ($anggota->nip_baru ?: '-') }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>No. Telp/HP</span><span>:</span>
                            <span>{{ $anggota->no_hp ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Jenis Kelamin</span><span>:</span>
                            <span>{{ $anggota->jenis_kelamin ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>No. Telp Rumah</span><span>:</span>
                            <span>{{ $anggota->no_telp_rumah ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Tanggal Lahir</span><span>:</span>
                            <span>
                                {{ $anggota->Tgl_Lahir
                                    ? \Carbon\Carbon::parse($anggota->Tgl_Lahir)->translatedFormat('d F Y')
                                    : '-' }}
                            </span>
                        </div>

                        <div class="detail-data-row">
                            <span>Status Anggota</span><span>:</span>
                            <span>{{ $statusAnggota ?: '-' }}</span>
                        </div>
                    </div>
                </section>

                <section class="detail-card">
                    <h3 class="detail-card-title">Data Kepegawaian</h3>

                    <div class="detail-employment-grid">
                        <div class="detail-data-row">
                            <span>Satuan Kerja</span><span>:</span>
                            <span>{{ $anggota->satuan_kerja ?: '-' }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Kelompok</span><span>:</span>
                            <span>{{ $kelompok ?: ($anggota->id_kelompok ?: '-') }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Golongan Pegawai</span><span>:</span>
                            <span>{{ $golongan ?: ($anggota->id_golongan ?: '-') }}</span>
                        </div>

                        <div class="detail-data-row">
                            <span>Gaji Per Bulan</span><span>:</span>
                            <span>
                                {{ $anggota->gaji_perbulan !== null
                                    ? 'Rp ' . number_format((float) $anggota->gaji_perbulan, 0, ',', '.')
                                    : '-' }}
                            </span>
                        </div>

                        <div class="detail-data-row">
                            <span>Tanggal Masuk</span><span>:</span>
                            <span>
                                {{ $anggota->tgl_masuk_anggota
                                    ? \Carbon\Carbon::parse($anggota->tgl_masuk_anggota)->translatedFormat('d F Y')
                                    : '-' }}
                            </span>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="detail-side-column">
                <section class="detail-card detail-finance-card">
                    <h3 class="detail-card-title">Ringkasan Keuangan</h3>

                    <div class="detail-finance-row">
                        <span>Total Simpanan</span><span>:</span>
                        <span>Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</span>
                    </div>

                    <div class="detail-finance-row">
                        <span>Simpanan Wajib Tercatat</span><span>:</span>
                        <span>Rp {{ number_format($totalSimpananWajib, 0, ',', '.') }}</span>
                    </div>

                    <div class="detail-finance-row">
                        <span>Total Pinjaman</span><span>:</span>
                        <span>
                            {{ $totalPinjaman === null
                                ? 'Belum tersedia'
                                : 'Rp ' . number_format((float) $totalPinjaman, 0, ',', '.') }}
                        </span>
                    </div>
                </section>
            </aside>

        </div>
    </div>

    {{-- TAB REKENING --}}
    <section class="detail-card detail-tab-content" id="tab-rekening">
        <h3 class="detail-card-title">Rekening Anggota</h3>

        <div class="detail-feature-empty">
            <div class="detail-feature-empty-title">Data rekening belum tersedia</div>
            <p>
                Struktur tabel rekening anggota belum tersedia pada database
                yang digunakan saat ini.
            </p>
        </div>
    </section>

    {{-- TAB SIMPANAN --}}
    <section class="detail-tab-content" id="tab-simpanan">

        <div class="detail-simpanan-layout">

            <div class="detail-card detail-simpanan-history">
                <div class="detail-simpanan-heading">
                    <h3 class="detail-card-title">Riwayat Simpanan</h3>

                    <a href="{{ route('simpanan.tambah') }}"
                        class="btn-detail-tambah-simpanan">
                        <span>+</span>
                        Tambah Simpanan
                    </a>
                </div>

                <div class="detail-simpanan-filter">
                    <div class="detail-simpanan-filter-field">
                        <label for="filterJenisSimpanan">Jenis Simpanan</label>
                        <select id="filterJenisSimpanan">
                            <option value="semua">Semua Jenis</option>
                            <option value="wajib">Simpanan Wajib</option>
                        </select>
                    </div>

                    <div class="detail-simpanan-filter-field">
                        <label for="filterPeriodeSimpanan">Periode</label>
                        <input type="month" id="filterPeriodeSimpanan">
                    </div>
                </div>

                <div class="detail-table-wrapper">
                    <table class="detail-table detail-simpanan-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Jenis Simpanan</th>
                                <th>Deskripsi</th>
                                <th>Nominal</th>
                                <th>Saldo</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayatSimpanan as $simpanan)
                                <tr
                                    data-jenis="wajib"
                                    data-periode="{{ $simpanan->periode_bayar
                                        ? \Carbon\Carbon::parse($simpanan->periode_bayar)->format('Y-m')
                                        : '' }}"
                                >
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $simpanan->tanggal_bayar
                                            ? \Carbon\Carbon::parse($simpanan->tanggal_bayar)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>Simpanan Wajib</td>

                                    <td>
                                        {{ $simpanan->keterangan
                                            ?: ($simpanan->periode_bayar
                                                ? 'Setoran ' . \Carbon\Carbon::parse($simpanan->periode_bayar)->translatedFormat('F Y')
                                                : 'Setoran') }}
                                    </td>

                                    <td class="detail-simpanan-nominal">
                                        Rp {{ number_format(
                                            (float) ($simpanan->nominal_diterima ?? $simpanan->nominal_wajib ?? 0),
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td>-</td>

                                    <td>
                                        <span class="detail-simpanan-status">Tercatat</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="detail-empty-cell">
                                        Belum ada riwayat simpanan wajib untuk anggota ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="detail-simpanan-footer">
                    <span>
                        Menampilkan {{ $riwayatSimpanan->count() }} transaksi simpanan wajib
                    </span>
                </div>
            </div>

            <aside class="detail-card detail-simpanan-summary-card">
                <h3 class="detail-card-title">Ringkasan Simpanan</h3>

                <div class="detail-simpanan-summary-row">
                    <span>Simpanan Wajib</span>
                    <span>
                        Rp {{ number_format((float) $totalSimpananWajib, 0, ',', '.') }}
                    </span>
                </div>

                <div class="detail-simpanan-summary-row">
                    <span>Total Simpanan</span>
                    <strong>
                        Rp {{ number_format((float) $totalSimpanan, 0, ',', '.') }}
                    </strong>
                </div>

                <p class="detail-simpanan-summary-note">
                    Rincian saldo jenis simpanan lainnya belum dapat dipisahkan
                    dari struktur transaksi yang tersedia.
                </p>
            </aside>

        </div>
    </section>

    {{-- TAB PINJAMAN --}}
    <section class="detail-card detail-tab-content" id="tab-pinjaman">
        <h3 class="detail-card-title">Riwayat Pinjaman</h3>

        <div class="detail-feature-empty">
            <div class="detail-feature-empty-title">Data pinjaman belum tersedia</div>
            <p>
                Struktur tabel transaksi pinjaman belum tersedia pada database
                saat ini. Riwayat pinjaman akan ditampilkan setelah tabel dan
                relasinya tersedia.
            </p>
        </div>
    </section>

    {{-- TAB TRANSAKSI --}}
    <section class="detail-card detail-tab-content" id="tab-transaksi">
        <h3 class="detail-card-title">Riwayat Transaksi</h3>

        <div class="detail-feature-empty">
            <div class="detail-feature-empty-title">Riwayat transaksi belum dapat dihubungkan</div>
            <p>
                Tabel TR_CATATAN_HARIAN belum memiliki kolom ID anggota.
                Karena itu, transaksi belum dapat dipastikan sebagai milik
                anggota ini hanya berdasarkan nama.
            </p>
        </div>
    </section>

</div>

@include('Anggota.partials.penutupan-modal')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.detail-tab');
    const contents = document.querySelectorAll('.detail-tab-content');

    function activateTab(tabName) {
        const targetId = 'tab-' + tabName;
        const target = document.getElementById(targetId);

        if (!target) {
            return;
        }

        tabs.forEach(function (tab) {
            tab.classList.toggle('active', tab.dataset.tab === tabName);
        });

        contents.forEach(function (content) {
            content.classList.toggle('active', content.id === targetId);
        });

        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabName);
        window.history.replaceState({}, '', url);
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activateTab(tab.dataset.tab);
        });
    });

    const params = new URLSearchParams(window.location.search);
    const requestedTab = params.get('tab');

    if (requestedTab && document.getElementById('tab-' + requestedTab)) {
        activateTab(requestedTab);
    }

    const filterJenis = document.getElementById('filterJenisSimpanan');
    const filterPeriode = document.getElementById('filterPeriodeSimpanan');
    const rows = document.querySelectorAll('.detail-simpanan-table tbody tr[data-jenis]');

    function filterSimpanan() {
        const jenis = filterJenis.value;
        const periode = filterPeriode.value;

        rows.forEach(function (row) {
            const cocokJenis = jenis === 'semua' || row.dataset.jenis === jenis;
            const cocokPeriode = periode === '' || row.dataset.periode === periode;

            row.hidden = !(cocokJenis && cocokPeriode);
        });
    }

    filterJenis.addEventListener('change', filterSimpanan);
    filterPeriode.addEventListener('change', filterSimpanan);
});
</script>
@endpush