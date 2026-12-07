<?php

namespace App\Http\Controllers;

use App\Models\Anggota;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();

        $anggotaAktif = Anggota::where(
            'apakah_masih_aktif',
            1
        )->count();

        $stats = [
            [
                'label' => 'Jumlah Anggota',
                'value' => '1.248',
                'change' => '3%',
                'trend' => 'up',
            ],
            [
                'label' => 'Total Simpanan',
                'value' => 'Rp 2.850.000.000',
                'change' => '5%',
                'trend' => 'up',
            ],
            [
                'label' => 'Total Pinjaman',
                'value' => 'Rp 1.920.000.000',
                'change' => '2%',
                'trend' => 'down',
            ],
            [
                'label' => 'Jumlah Transaksi',
                'value' => '4.291',
                'change' => '12%',
                'trend' => 'up',
            ],
        ];

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep'];

        // Data grafik sementara untuk kebutuhan tampilan.
        $chartSavings = [900, 950, 1250, 1230, 1350, 1500, 1600, 1630, 1900];
        $chartLoans = [400, 500, 750, 760, 850, 980, 1020, 1050, 1180];

        $activities = [
            [
                'date' => '23 Sep 2025 10:24',
                'type' => 'Simpanan',
                'description' => 'Setoran simpanan wajib oleh Budi Santoso',
                'amount' => 'Rp 500.000',
            ],
            [
                'date' => '23 Sep 2025 09:17',
                'type' => 'Pinjaman',
                'description' => 'Pembayaran angsuran oleh Siti Aminah',
                'amount' => 'Rp 1.000.000',
            ],
            [
                'date' => '22 Sep 2025 15:42',
                'type' => 'Pinjaman',
                'description' => 'Transaksi pinjaman oleh Anisa Putri',
                'amount' => 'Rp 750.000',
            ],
            [
                'date' => '22 Sep 2025 11:08',
                'type' => 'Simpanan',
                'description' => 'Setoran simpanan sukarela oleh Andi Pratama',
                'amount' => 'Rp 750.000',
            ],
            [
                'date' => '21 Sep 2025 14:30',
                'type' => 'Simpanan',
                'description' => 'Setoran simpanan wajib oleh Rudi Hermawan',
                'amount' => 'Rp 500.000',
            ],
            [
                'date' => '21 Sep 2025 09:15',
                'type' => 'Pinjaman',
                'description' => 'Transaksi pinjaman oleh Dewi Lestari',
                'amount' => 'Rp 1.000.000',
            ],
        ];

        $memberSummary = [
            ['label' => 'Aktif', 'value' => '1.180'],
            ['label' => 'Nonaktif', 'value' => '23'],
        ];

        $savings = [
            [
                'label' => 'Simpanan Pokok',
                'amount' => 'Rp 427.565.000',
                'percentage' => 15,
                'color' => '#086B55',
            ],
            [
                'label' => 'Simpanan Wajib',
                'amount' => 'Rp 1.567.230.000',
                'percentage' => 55,
                'color' => '#21977C',
            ],
            [
                'label' => 'Simpanan Sukarela',
                'amount' => 'Rp 855.635.000',
                'percentage' => 30,
                'color' => '#D5EEE5',
            ],
            [
                'label' => 'Simpanan Berjangka',
                'amount' => 'Belum tersedia',
                'percentage' => 0,
                'color' => '#A8CFC2',
            ],
        ];

        return view('dashboard.dashboard', compact(
            'stats',
            'months',
            'chartSavings',
            'chartLoans',
            'activities',
            'memberSummary',
            'savings', 
            'totalAnggota',
            'anggotaAktif'
        ));
    }
}
