@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
    {{-- Ringkasan --}}
    <section class="stats-grid">
        <article class="stat-card">
            <p class="stat-label">Jumlah Anggota</p>
            <h2>{{ number_format($totalAnggota, 0, ',', '.') }}</h2>
            <p class="stat-change">
                <span class="stat-indicator positive">▲ 3%</span>
                <span class="stat-period">dari bulan lalu</span>
            </p>
        </article>

        <article class="stat-card">
            <p class="stat-label">Total Simpanan</p>
            <h2>Rp 2.850.000</h2>
            <p class="stat-change">
                <span class="stat-indicator positive">▲ 5%</span>
                <span class="stat-period">dari bulan lalu</span>
            </p>
        </article>

        <article class="stat-card">
            <p class="stat-label">Total Pinjaman</p>
            <h2>Rp 1.920.000</h2>
            <p class="stat-change">
                <span class="stat-indicator negative">▼ 2%</span>
                <span class="stat-period">dari bulan lalu</span>
            </p>
        </article>

        <article class="stat-card">
            <p class="stat-label">Jumlah Transaksi</p>
            <h2>4.291</h2>
            <p class="stat-change">
                <span class="stat-indicator positive">▲ 12%</span>
                <span class="stat-period">dari bulan lalu</span>
            </p>
        </article>
    </section>

    {{-- Grafik dan distribusi simpanan --}}
    <section class="dashboard-grid">
        <article class="content-card finance-card">
            <div class="card-heading">
                <h3>Perkembangan Simpanan dan Pinjaman</h3>

                <div class="chart-filters">
                    <select aria-label="Pilih tahun">
                        <option>2026</option>
                        <option>2025</option>
                        <option>2024</option>
                    </select>
                </div>
            </div>

            <div class="chart-legend">
                <span>
                    <i class="legend-dot savings-dot"></i>
                    Simpanan
                </span>
                <span>
                    <i class="legend-dot loans-dot"></i>
                    Pinjaman
                </span>
            </div>

            <div class="line-chart">
                <svg viewBox="0 0 700 260" role="img"
                     aria-label="Grafik perkembangan simpanan dan pinjaman">
                    <g class="chart-grid-lines">
                        <line x1="65" y1="25" x2="680" y2="25" />
                        <line x1="65" y1="75" x2="680" y2="75" />
                        <line x1="65" y1="125" x2="680" y2="125" />
                        <line x1="65" y1="175" x2="680" y2="175" />
                        <line x1="65" y1="225" x2="680" y2="225" />

                        <line x1="65" y1="25" x2="65" y2="225" />
                        <line x1="142" y1="25" x2="142" y2="225" />
                        <line x1="219" y1="25" x2="219" y2="225" />
                        <line x1="296" y1="25" x2="296" y2="225" />
                        <line x1="373" y1="25" x2="373" y2="225" />
                        <line x1="450" y1="25" x2="450" y2="225" />
                        <line x1="527" y1="25" x2="527" y2="225" />
                        <line x1="604" y1="25" x2="604" y2="225" />
                        <line x1="680" y1="25" x2="680" y2="225" />
                    </g>

                    <g class="chart-axis-labels">
                        <text x="5" y="29">2 miliar</text>
                        <text x="5" y="79">1,5 miliar</text>
                        <text x="5" y="129">1 miliar</text>
                        <text x="5" y="179">500 juta</text>
                        <text x="38" y="229">0</text>

                        <text x="57" y="249">Jan</text>
                        <text x="134" y="249">Feb</text>
                        <text x="211" y="249">Mar</text>
                        <text x="288" y="249">Apr</text>
                        <text x="365" y="249">Mei</text>
                        <text x="442" y="249">Jun</text>
                        <text x="519" y="249">Jul</text>
                        <text x="596" y="249">Agu</text>
                        <text x="671" y="249">Sep</text>
                    </g>

                    <polyline class="savings-line"
                        points="65,145 142,130 219,105 296,108 373,95 450,75 527,65 604,62 680,40" />

                    <polyline class="loans-line"
                        points="65,190 142,180 219,155 296,154 373,145 450,130 527,126 604,123 680,112" />

                    <g class="savings-points">
                        <circle cx="65" cy="145" r="3.5" />
                        <circle cx="142" cy="130" r="3.5" />
                        <circle cx="219" cy="105" r="3.5" />
                        <circle cx="296" cy="108" r="3.5" />
                        <circle cx="373" cy="95" r="3.5" />
                        <circle cx="450" cy="75" r="3.5" />
                        <circle cx="527" cy="65" r="3.5" />
                        <circle cx="604" cy="62" r="3.5" />
                        <circle cx="680" cy="40" r="3.5" />
                    </g>

                    <g class="loans-points">
                        <circle cx="65" cy="190" r="3.5" />
                        <circle cx="142" cy="180" r="3.5" />
                        <circle cx="219" cy="155" r="3.5" />
                        <circle cx="296" cy="154" r="3.5" />
                        <circle cx="373" cy="145" r="3.5" />
                        <circle cx="450" cy="130" r="3.5" />
                        <circle cx="527" cy="126" r="3.5" />
                        <circle cx="604" cy="123" r="3.5" />
                        <circle cx="680" cy="112" r="3.5" />
                    </g>
                </svg>
            </div>
        </article>

        <article class="content-card distribution-card">
            <div class="card-heading">
                <h3>Distribusi Jenis Simpanan</h3>
            </div>

            <div class="distribution-main">
                <div class="donut-chart" aria-label="Distribusi jenis simpanan">
                    <div class="donut-center">
                        <span>Total</span>
                        <strong>Rp 2,85 M</strong>
                    </div>

                    <span class="donut-tooltip tooltip-pokok">
                        Simpanan Pokok<br>
                        <strong>15%</strong>
                    </span>

                    <span class="donut-tooltip tooltip-wajib">
                        Simpanan Wajib<br>
                        <strong>55%</strong>
                    </span>

                    <span class="donut-tooltip tooltip-sukarela">
                        Simpanan Sukarela<br>
                        <strong>30%</strong>
                    </span>
                </div>

                <div class="distribution-legend">
                    <div class="distribution-item">
                        <span class="distribution-name">
                            <i class="legend-dot pokok-dot"></i>
                            Simpanan Pokok
                        </span>
                        <strong>Rp 5.000.000</strong>
                    </div>

                    <div class="distribution-item">
                        <span class="distribution-name">
                            <i class="legend-dot wajib-dot"></i>
                            Simpanan Wajib
                        </span>
                        <strong>Rp 10.000.000</strong>
                    </div>

                    <div class="distribution-item">
                        <span class="distribution-name">
                            <i class="legend-dot sukarela-dot"></i>
                            Simpanan Sukarela
                        </span>
                        <strong>Rp 15.000.000</strong>
                    </div>
                </div>
            </div>
        </article>
    </section>

    {{-- Aktivitas terbaru --}}
    <section class="content-card activity-card">
        <div class="card-heading">
            <h3>Aktivitas Terbaru</h3>
        </div>

        <div class="table-wrapper">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>23 Sep 2026</td>
                        <td><span class="type-badge savings-badge">Simpanan</span></td>
                        <td>Setoran simpanan wajib oleh Budi Santoso</td>
                        <td>Rp 500.000</td>
                    </tr>

                    <tr>
                        <td>23 Sep 2026</td>
                        <td><span class="type-badge loan-badge">Pinjaman</span></td>
                        <td>Pembayaran angsuran oleh Siti Aminah</td>
                        <td>Rp 1.000.000</td>
                    </tr>

                    <tr>
                        <td>22 Sep 2026</td>
                        <td><span class="type-badge member-badge">Anggota</span></td>
                        <td>Penambahan anggota baru Anisa Putri</td>
                        <td>-</td>
                    </tr>

                    <tr>
                        <td>22 Sep 2026</td>
                        <td><span class="type-badge savings-badge">Simpanan</span></td>
                        <td>Setoran simpanan sukarela oleh Andi Pratama</td>
                        <td>Rp 750.000</td>
                    </tr>

                    <tr>
                        <td>21 Sep 2026</td>
                        <td><span class="type-badge loan-badge">Pinjaman</span></td>
                        <td>Pengajuan pinjaman baru oleh Rudi Hermawan</td>
                        <td>Rp 10.000.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
