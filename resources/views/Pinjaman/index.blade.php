@extends('layouts.app')

@section('title', 'Data Pinjaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pinjaman.css') }}">
@endpush

@section('content')
<div class="pinjaman-page">

    <div class="pinjaman-page-header">
        <h1>Data Pinjaman</h1>

        <div class="pinjaman-breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>&rsaquo;</span>
            <span>Pinjaman</span>
        </div>
    </div>

    <div class="pinjaman-summary">
        <div class="pinjaman-summary-card">
            <span>Sisa Pinjaman</span>
            <strong>
                Rp {{ number_format((float) $ringkasan->total_sisa_pinjaman, 0, ',', '.') }}
            </strong>
        </div>

        <div class="pinjaman-summary-card">
            <span>Pinjaman Aktif</span>
            <strong>{{ number_format($jumlahAktif, 0, ',', '.') }}</strong>
        </div>

        <div class="pinjaman-summary-card">
            <span>Pinjaman Lewat Jatuh Tempo</span>
            <strong>{{ number_format($jumlahTerlambat, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="pinjaman-data-card">

        @if (session('success'))
            <div class="pinjaman-alert pinjaman-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="pinjaman-alert pinjaman-alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form
            action="{{ route('pinjaman.index') }}"
            method="GET"
            class="pinjaman-filter-form"
            id="pinjamanFilterForm">

            <div class="pinjaman-filter-search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>

                <input
                    type="search"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Cari anggota atau pinjaman..."
                    aria-label="Cari anggota atau pinjaman">
            </div>

            <div class="pinjaman-filter-field">
                <label for="kode">Kode Pinjaman</label>
                <select name="kode" id="kode" class="auto-filter">
                    <option value="">Semua Kode</option>

                    @foreach ($daftarKode as $itemKode)
                        <option
                            value="{{ $itemKode }}"
                            @selected($kode === $itemKode)>
                            {{ $itemKode }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pinjaman-filter-field">
                <label for="status">Status</label>
                <select name="status" id="status" class="auto-filter">
                    <option value="">Semua Status</option>
                    <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                    <option value="Lunas" @selected($status === 'Lunas')>Lunas</option>
                    <option value="Lewat Jatuh Tempo" @selected($status === 'Lewat Jatuh Tempo')>
                        Lewat Jatuh Tempo
                    </option>
                </select>
            </div>

            <div class="pinjaman-filter-field">
                <label for="periode">Periode</label>
                <input
                    type="month"
                    name="periode"
                    id="periode"
                    value="{{ $periode }}"
                    class="auto-filter">
            </div>

            <div class="pinjaman-filter-actions">
                <a href="{{ route('pinjaman.index') }}" class="btn-reset-pinjaman">
                    <span>&#8635;</span>
                    Reset Filter
                </a>

                <a href="{{ route('pinjaman.create') }}" class="btn-tambah-pinjaman">
                    <span>+</span>
                    Tambah Pinjaman
                </a>
            </div>

            <input type="hidden" name="per_page" value="{{ $perPage }}">
        </form>

        <div class="pinjaman-table-wrapper">
            <table class="pinjaman-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Nama Pinjaman</th>
                        <th>Nominal</th>
                        <th>Sisa Pinjaman</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pinjaman as $item)
                        <tr>
                            <td>{{ $pinjaman->firstItem() + $loop->index }}</td>

                            <td>{{ $item->nomor_anggota ?: '-' }}</td>

                            <td class="pinjaman-nama-anggota">
                                {{ $item->nama_lengkap ?: '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>{{ $item->nama_pinjaman ?: '-' }}</td>

                            <td class="pinjaman-nominal">
                                Rp {{ number_format((float) $item->nominal_pinjaman, 0, ',', '.') }}
                            </td>

                            <td class="pinjaman-sisa">
                                Rp {{ number_format((float) $item->sisa_pinjaman, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($item->status_pinjaman === 'Lunas')
                                    <span class="pinjaman-status status-lunas">Lunas</span>
                                @elseif ($item->status_pinjaman === 'Lewat Jatuh Tempo')
                                    <span class="pinjaman-status status-terlambat">Terlambat</span>
                                @else
                                    <span class="pinjaman-status status-aktif">Aktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="pinjaman-action-buttons">
                                    <a
                                        href="{{ url('/pinjaman/' . $item->id) }}"
                                        class="pinjaman-action-btn"
                                        title="Lihat detail"
                                        aria-label="Lihat detail pinjaman">

                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="pinjaman-empty">
                                <strong>Data pinjaman tidak ditemukan.</strong>
                                <p>
                                    @if ($search !== '' || $kode !== '' || $status !== '' || $periode !== '')
                                        Coba ubah atau reset filter pencarian.
                                    @else
                                        Belum ada data pinjaman yang tersedia.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pinjaman-pagination">
            <div class="pinjaman-pagination-info">
                Menampilkan {{ $pinjaman->firstItem() ?? 0 }}–{{ $pinjaman->lastItem() ?? 0 }}
                dari {{ number_format($pinjaman->total(), 0, ',', '.') }} data
            </div>

            <div class="pinjaman-pagination-controls">
                <div class="pinjaman-pagination-links">
                    {{ $pinjaman->links() }}
                </div>

                <form action="{{ route('pinjaman.index') }}" method="GET" class="pinjaman-per-page-form">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="kode" value="{{ $kode }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="hidden" name="periode" value="{{ $periode }}">

                    <label for="per_page_select">Tampilkan</label>

                    <select name="per_page" id="per_page_select">
                        <option value="10" @selected($perPage === 10)>10</option>
                        <option value="25" @selected($perPage === 25)>25</option>
                        <option value="50" @selected($perPage === 50)>50</option>
                    </select>

                    <span>data per halaman</span>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('pinjamanFilterForm');

    if (!form) return;

    const search = document.getElementById('search');
    const filters = form.querySelectorAll('.auto-filter');
    const perPage = document.getElementById('per_page_select');

    let searchTimer;

    filters.forEach(function (filter) {
        filter.addEventListener('change', function () {
            form.requestSubmit();
        });
    });

    search.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            form.requestSubmit();
        }, 500);
    });

    if (perPage) {
        perPage.addEventListener('change', function () {
            perPage.form.requestSubmit();
        });
    }
});
</script>
@endsection