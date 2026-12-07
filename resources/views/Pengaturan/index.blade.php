@extends('layouts.app')

@section('title', 'Pengaturan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')
<div class="pengaturan-page">
    <div class="pengaturan-header">
        <h1>Pengaturan</h1>
    </div>

    <div class="pengaturan-menu-grid">
        <a href="{{ route('pengaturan.status-anggota') }}"
            class="pengaturan-menu-card">
            <div class="pengaturan-menu-content">
                <h3>Status Anggota</h3>
                <p>Kelola daftar status keanggotaan koperasi.</p>
            </div>
        </a>

        <a href="{{ route('pengaturan.golongan-pegawai') }}"
            class="pengaturan-menu-card">
            <div class="pengaturan-menu-content">
                <h3>Golongan Pegawai</h3>
                <p>Kelola data golongan pegawai anggota.</p>
            </div>
        </a>

        <a href="{{ route('pengaturan.kelompok') }}"
            class="pengaturan-menu-card">
            <div class="pengaturan-menu-content">
                <h3>Kelompok</h3>
                <p>Kelola data kelompok anggota.</p>
            </div>
        </a>

        <a href="{{ route('pengaturan.satuan-kerja') }}"
            class="pengaturan-menu-card">
            <div class="pengaturan-menu-content">
                <h3>Satuan Kerja</h3>
                <p>Kelola data satuan kerja anggota.</p>
            </div>
        </a>

        <a href="{{ route('pengaturan.kode-rekening') }}"
            class="pengaturan-menu-card">
            <div class="pengaturan-menu-content">
                <h3>Kode Rekening</h3>
                <p>Kelola referensi kode rekening.</p>
            </div>
        </a>


        <a href="{{ route('pengaturan.jenis-transaksi') }}"
            class="pengaturan-menu-card">
            <div class="pengaturan-menu-content">
                <h3>Jenis Transaksi</h3>
                <p>Kelola referensi jenis transaksi.</p>
            </div>
        </a>

    </div>
</div>
@endsection