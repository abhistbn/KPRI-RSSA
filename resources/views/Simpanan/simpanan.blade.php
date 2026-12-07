
@extends('layouts.app')

@section('title', 'Data Simpanan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/simpanan.css') }}">
@endpush

@section('content')
<div class="simpanan-page">

    <div class="simpanan-page-header">
        <div>
            <h1>Data Simpanan</h1>
        </div>

        <a href="{{ url('/simpanan/tambah') }}" class="btn-tambah-simpanan">
            <span class="btn-icon">+</span>
            Tambah Simpanan
        </a>
    </div>

    @if (session('success'))
        <div class="simpanan-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="simpanan-alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="simpanan-summary">
        <div class="simpanan-summary-card">
            <span class="summary-label">Total Saldo Simpanan</span>
            <strong>
                Rp {{ number_format((float) $totalSaldo, 0, ',', '.') }}
            </strong>
        </div>

        <div class="simpanan-summary-card">
            <span class="summary-label">Jumlah Anggota</span>
            <strong>
                {{ number_format($jumlahAnggota, 0, ',', '.') }}
            </strong>
        </div>

        <div class="simpanan-summary-card">
            <span class="summary-label">Transaksi Bulan Ini</span>
            <strong>
                {{ number_format($transaksiBulanIni, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    <div class="simpanan-data-card">

        {{-- FILTER --}}
        <div class="simpanan-filter-card">
            <form
                action="{{ route('simpanan.index') }}"
                method="GET"
                class="simpanan-filter-form"
                id="simpananFilterForm">

                <div class="filter-field filter-search">
                    <label for="search">Pencarian</label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nomor atau nama anggota..."
                        aria-label="Cari anggota atau transaksi">
                </div>

                <div class="filter-field">
                    <label for="jenis_simpanan">Jenis Simpanan</label>
                    <select name="jenis_simpanan" id="jenis_simpanan">
                        <option value="">Semua Jenis Simpanan</option>

                        @foreach ($jenisSimpanan as $key => $label)
                            <option
                                value="{{ $key }}"
                                {{ $jenisFilter === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="status">Status Anggota</label>
                    <select name="status" id="status">
                        <option value="">Semua Status</option>
                        <option value="1"
                            {{ $statusFilter === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0"
                            {{ $statusFilter === '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="periode">Periode</label>
                    <input
                        type="month"
                        name="periode"
                        id="periode"
                        value="{{ $periode }}">
                </div>

                <div class="filter-actions">
                    <button
                        type="button"
                        class="btn-reset-filter"
                        id="btnResetFilter">
                        ↻ Reset Filter
                    </button>
                </div>

            </form>
        </div>

        {{-- TABEL --}}
        <div class="simpanan-table-card">
            <div class="table-responsive">
                <table class="simpanan-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Jenis Simpanan</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Tanggal Transaksi</th>
                            <th>Bukti Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($simpanan as $item)
                            <tr>
                                <td>
                                    {{ $simpanan->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $item->nomor_anggota ?: '-' }}
                                </td>

                                <td class="simpanan-name">
                                    {{ $item->nama_lengkap ?: '-' }}
                                </td>

                                <td>
                                    {{ $jenisSimpanan[$item->jenis_simpanan] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->periode_bayar
                                        ? \Illuminate\Support\Carbon::parse($item->periode_bayar)->format('m/Y')
                                        : '-' }}
                                </td>

                                <td class="simpanan-nominal">
                                    Rp {{ number_format((float) ($item->nominal ?? 0), 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->tanggal_transaksi
                                        ? \Illuminate\Support\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $item->bukti_transaksi ?: '-' }}
                                </td>

                                <td class="aksi-cell">
                                    <div class="aksi-buttons">
                                        <a
                                            href="{{ url('/simpanan/' . $item->id) }}"
                                            class="aksi-btn aksi-btn-detail"
                                            title="Lihat detail"
                                            aria-label="Lihat detail simpanan">

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="19"
                                                height="19"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">

                                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                        </a>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="table-empty">
                                    <strong>Data simpanan tidak ditemukan.</strong>

                                    <p>
                                        @if ($search !== '')
                                            Coba ubah kata kunci pencarian.
                                        @else
                                            Belum ada data simpanan yang tersedia.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="simpanan-pagination">
                <div class="pagination-info">
                    Menampilkan
                    {{ $simpanan->firstItem() ?? 0 }}–{{ $simpanan->lastItem() ?? 0 }}
                    dari {{ number_format($simpanan->total(), 0, ',', '.') }}
                    transaksi
                </div>

                <div class="pagination-links">
                    {{ $simpanan->links() }}
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('simpananFilterForm');

        if (!form) return;

        const search = document.getElementById('search');

        const filters = [
            document.getElementById('jenis_simpanan'),
            document.getElementById('status'),
            document.getElementById('periode')
        ];

        const resetButton = document.getElementById('btnResetFilter');

        let searchTimer;

        // Pencarian otomatis dengan jeda 500 ms
        search.addEventListener('input', function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                form.requestSubmit();
            }, 500);
        });

        // Filter otomatis ketika pilihan berubah
        filters.forEach(function (filter) {
            filter.addEventListener('change', function () {
                clearTimeout(searchTimer);
                form.requestSubmit();
            });
        });

        // Reset seluruh filter
        resetButton.addEventListener('click', function () {
            clearTimeout(searchTimer);

            search.value = '';

            filters.forEach(function (filter) {
                filter.value = '';
            });

            form.requestSubmit();
        });
    });
</script>
@endsection
