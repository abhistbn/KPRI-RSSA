<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - KPRI RSSA</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">KPRI RSSA</div>

        <nav class="sidebar-menu">
            <a href="{{ url('/dashboard') }}"
               class="menu-link {{ request()->is('dashboard') ? 'active' : '' }}">
               <div></div>
                <span>Dashboard</span>
            </a>

            <a href="{{ url('/anggota') }}"
               class="menu-link {{ request()->is('anggota*') ? 'active' : '' }}">
               <div></div>
                <span>Anggota</span>
            </a>

            <a href="{{ url('/simpanan') }}"
               class="menu-link {{ request()->is('simpanan*') ? 'active' : '' }}">
               <div></div>
                <span>Simpanan</span>
            </a>

            <a href="{{ url('/pinjaman') }}"
               class="menu-link {{ request()->is('pinjaman*') ? 'active' : '' }}">
               <div></div>
                <span>Pinjaman</span>
            </a>

            <a href="{{ url('/pengaturan') }}"
               class="menu-link {{ request()->is('pengaturan*') ? 'active' : '' }}">
               <div></div>
                <span>Pengaturan</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link logout-link">
               <div></div>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div class="topbar-search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8"/>
                    <path d="m16 16 5 5"/>
                </svg>
                <input type="search" placeholder="Cari anggota, transaksi..." aria-label="Cari anggota atau transaksi">
            </div>

            <div class="topbar-right">
                <svg class="calendar-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M7 3v4M17 3v4M3 10h18"/>
                </svg>

                <span class="topbar-date">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </span>

                <div class="profile-area">
                    <svg class="profile-icon" viewBox="0 0 40 40" aria-hidden="true">
                        <circle cx="20" cy="20" r="18"/>
                        <circle cx="20" cy="14" r="6"/>
                        <path d="M9 32a11 11 0 0 1 22 0"/>
                    </svg>
                    <span class="profile-name">{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
            </div>
        </header>

        <section class="page-content">
            @yield('content')
        </section>
    </main>
</div>

@stack('scripts')
</body>
</html>