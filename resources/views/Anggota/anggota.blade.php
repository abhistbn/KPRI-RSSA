@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
@endpush

@section('content')
<div class="anggota-page">

    <div class="anggota-page-header">
        <h1>Data Anggota</h1>

        <a href="{{ route('anggota.create') }}" class="btn-tambah-anggota">
            <span>+</span>
            Tambah Anggota
        </a>
    </div>

    @if (session('success'))
    <div class="anggota-alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="anggota-summary">
        <div class="anggota-summary-card">
            <span class="summary-label">Total Anggota</span>
            <strong>{{ number_format($totalAnggota, 0, ',', '.') }}</strong>
        </div>

        <div class="anggota-summary-card">
            <span class="summary-label">Anggota Aktif</span>
            <strong>{{ number_format($anggotaAktif, 0, ',', '.') }}</strong>
            <span class="summary-percentage">
                {{ $totalAnggota > 0 ? ceil(($anggotaAktif / $totalAnggota) * 100) : 0 }} %<span class="summary-total"> dari total</span>
            </span>
        </div>

        <div class="anggota-summary-card">
            <span class="summary-label">Anggota Nonaktif</span>
            <strong>{{ number_format($anggotaNonaktif, 0, ',', '.') }}</strong>
            <span class="summary-percentage">
                {{ $totalAnggota > 0 ? ceil(($anggotaNonaktif / $totalAnggota) * 100) : 0 }} %<span class="summary-total"> dari total</span>
            </span>
        </div>
    </div>

    <div class="anggota-data-card">
        <div class="anggota-filter-card">
            <form
                action="{{ route('anggota.filter') }}"
                method="POST"
                class="anggota-filter-form"
                id="anggotaFilterForm">
                @csrf

                <input type="hidden" name="reset" id="resetFilter" value="0">

                <div class="filter-field filter-search">
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Cari anggota, transaksi..."
                        aria-label="Cari anggota">
                </div>

                <div class="filter-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="auto-filter">
                        <option value="">Semua Status</option>
                        <option value="1" @selected((string) ($filters['status'] ?? '' )==='1' )>
                            Aktif
                        </option>
                        <option value="0" @selected((string) ($filters['status'] ?? '' )==='0' )>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="golongan">Golongan Pegawai</label>
                    <select id="golongan" name="golongan" class="auto-filter">
                        <option value="">Semua Golongan</option>

                        @foreach ($daftarStatusAnggota as $statusAnggota)
                        <option
                            value="{{ $statusAnggota->id }}"
                            @selected((string) ($filters['golongan'] ?? '' )===(string) $statusAnggota->id)
                            >
                            {{ $statusAnggota->status_anggota }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="kelompok">Kelompok</label>
                    <select id="kelompok" name="kelompok" class="auto-filter">
                        <option value="">Semua Kelompok</option>

                        @foreach ($daftarKelompok as $kelompok)
                        <option
                            value="{{ $kelompok->nama_kelompok }}"
                            @selected((string) ($filters['kelompok'] ?? '' )===(string) $kelompok->nama_kelompok)
                            >
                            {{ $kelompok->nama_kelompok }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="button" class="btn-reset-filter" id="btnResetFilter">
                        ↻ Reset Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="anggota-table-card">
            <div class="table-responsive">
                <table class="anggota-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Golongan Pegawai</th>
                            <th>Kelompok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($anggota as $item)
                        <tr>
                            <td>{{ $anggota->firstItem() + $loop->index }}</td>
                            <td>{{ $item->nomor_anggota ?: '-' }}</td>
                            <td class="anggota-name">{{ $item->nama_lengkap ?: '-' }}</td>
                            <td>{{ $item->status_anggota_nama ?: '-' }}</td>
                            <td>{{ $item->id_kelompok ?: '-' }}</td>
                            <td>
                                @if ((int) $item->apakah_masih_aktif === 1)
                                <span class="status-badge status-aktif">Aktif</span>
                                @else
                                <span class="status-badge status-nonaktif">Nonaktif</span>
                                @endif
                            </td>
                            <td class="aksi-cell">
                                <div class="aksi-buttons">
                                    <a href="{{ route('anggota.detail', $item->id) }}"
                                        class="aksi-btn aksi-btn-detail"
                                        title="Lihat detail"
                                        aria-label="Lihat detail anggota">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="19" height="19"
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

                                    <a href="{{ route('anggota.edit', $item->id) }}"
                                        class="aksi-btn aksi-btn-edit"
                                        title="Edit anggota"
                                        aria-label="Edit anggota">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="19" height="19"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="table-empty">
                                <strong>Data anggota tidak ditemukan.</strong>
                                <p>Coba ubah kata kunci atau filter yang digunakan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="anggota-pagination">
                <div class="pagination-info">
                    Menampilkan {{ $anggota->firstItem() ?? 0 }}–{{ $anggota->lastItem() ?? 0 }}
                    dari {{ number_format($anggota->total(), 0, ',', '.') }} anggota
                </div>

                <div class="pagination-links">
                    {{ $anggota->links() }}
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('anggotaFilterForm');

        if (!form) {
            return;
        }

        const dropdowns = form.querySelectorAll('.auto-filter');
        const search = document.getElementById('search');
        const resetInput = document.getElementById('resetFilter');
        const resetButton = document.getElementById('btnResetFilter');

        let searchTimer;

        // Filter otomatis ketika dropdown berubah.
        dropdowns.forEach(function(dropdown) {
            dropdown.addEventListener('change', function() {
                clearTimeout(searchTimer);
                resetInput.value = '0';
                form.requestSubmit();
            });
        });

        // Pencarian otomatis setelah pengguna berhenti mengetik.
        search.addEventListener('input', function() {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function() {
                resetInput.value = '0';
                form.requestSubmit();
            }, 500);
        });

        // Reset filter tanpa form bersarang.
        resetButton.addEventListener('click', function() {
            clearTimeout(searchTimer);

            search.value = '';

            dropdowns.forEach(function(dropdown) {
                dropdown.value = '';
            });

            resetInput.value = '1';
            form.requestSubmit();
        });
    });
</script>
@endsection