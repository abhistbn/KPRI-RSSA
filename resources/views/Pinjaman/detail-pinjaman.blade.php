@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pinjaman.css') }}">
@endpush

@section('content')
<div class="pinjaman-detail-page">

    <div class="page-header">
        <div>
            <h1>Detail Pinjaman</h1>
        </div>

        <a href="{{ route('pinjaman.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    @if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="alert-error">
        @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="pinjaman-detail-card">
        <h3>Informasi Pinjaman</h3>

        <div class="detail-grid">
            <div>
                <span>Nomor Pinjaman</span>
                <strong>{{ $pinjaman->nomor_pinjaman }}</strong>
            </div>

            <div>
                <span>Nama Pinjaman</span>
                <strong>{{ $pinjaman->nama_pinjaman }}</strong>
            </div>

            <div>
                <span>Kode Pinjaman</span>
                <strong>{{ $pinjaman->kode_pinjaman }}</strong>
            </div>

            <div>
                <span>Nomor Anggota</span>
                <strong>{{ $pinjaman->nomor_anggota ?? '-' }}</strong>
            </div>

            <div>
                <span>Nama Anggota</span>
                <strong>{{ $pinjaman->nama_lengkap ?? '-' }}</strong>
            </div>

            <div>
                <span>Tanggal Pengajuan</span>
                <strong>
                    {{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d/m/Y') }}
                </strong>
            </div>

            <div>
                <span>Tanggal Pencairan</span>
                <strong>
                    {{ $pinjaman->tanggal_pencairan
                        ? \Carbon\Carbon::parse($pinjaman->tanggal_pencairan)->format('d/m/Y')
                        : '-' }}
                </strong>
            </div>

            <div>
                <span>Jumlah Angsuran</span>
                <strong>{{ $pinjaman->jumlah_angsuran }} Bulan</strong>
            </div>

            <div>
                <span>Nominal Pinjaman</span>
                <strong>
                    Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Nominal Angsuran</span>
                <strong>
                    Rp {{ number_format($pinjaman->nominal_angsuran, 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail-full">
                <span>Keterangan</span>
                <strong>{{ $pinjaman->keterangan ?: '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="pinjaman-summary">
        <div class="summary-card">
            <span>Total Pinjaman</span>
            <strong>
                Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
            </strong>
        </div>

        <div class="summary-card">
            <span>Total Dibayar</span>
            <strong>
                Rp {{ number_format($totalDibayar, 0, ',', '.') }}
            </strong>
        </div>

        <div class="summary-card">
            <span>Sisa Pinjaman</span>
            <strong>
                Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}
            </strong>
        </div>

        <div class="summary-card">
            <span>Angsuran Lunas</span>
            <strong>
                {{ $jumlahAngsuranLunas }} / {{ $angsuran->count() }}
            </strong>
        </div>
    </div>

    <div class="pinjaman-detail-card">
        <div class="table-header">
            <h3>Jadwal Angsuran</h3>
        </div>

        <div class="table-responsive">
            <table class="pinjaman-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jatuh Tempo</th>
                        <th>Nominal Angsuran</th>
                        <th>Tanggal Bayar</th>
                        <th>Nominal Dibayar</th>
                        <th>Bukti Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($angsuran as $item)
                    @php
                    $lunas = (float) $item->nominal_dibayar >= (float) $item->nominal_angsuran;
                    @endphp

                    <tr>
                        <td>{{ $item->angsuran_ke }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}
                        </td>

                        <td>
                            Rp {{ number_format($item->nominal_angsuran, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->tanggal_bayar
                    ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y')
                    : '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($item->nominal_dibayar, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->bukti_pembayaran ?: '-' }}</td>

                        <td>
                            <span class="status-angsuran {{ $lunas ? 'lunas' : 'belum-lunas' }}">
                                {{ $lunas ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </td>

                        <td>
                            @if (!$lunas)
                            <details class="payment-action">
                                <summary class="btn-bayar">Bayar Angsuran</summary>

                                <form
                                    action="{{ route('pinjaman.angsuran.bayar', [
                                'id' => $pinjaman->id,
                                'angsuranId' => $item->id
                            ]) }}"
                                    method="POST"
                                    class="payment-form">
                                    @csrf

                                    <label>Tanggal Pembayaran</label>
                                    <input
                                        type="date"
                                        name="tanggal_bayar"
                                        value="{{ date('Y-m-d') }}"
                                        required>

                                    <label>Nominal Pembayaran</label>
                                    <input
                                        type="number"
                                        name="nominal_dibayar"
                                        value="{{ $item->nominal_angsuran }}"
                                        min="0"
                                        step="0.01"
                                        required>

                                    <label>Bukti Pembayaran</label>
                                    <input
                                        type="text"
                                        name="bukti_pembayaran"
                                        maxlength="50"
                                        placeholder="Nomor bukti pembayaran">

                                    <button type="submit" class="btn-simpan-bayar">
                                        Simpan Pembayaran
                                    </button>
                                </form>
                            </details>
                            @else
                            <span class="payment-done">Sudah Dibayar</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada data angsuran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection