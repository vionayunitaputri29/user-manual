<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class TransaksiController extends BaseController
{
    public function index()
    {
        $transaksi = [
            [
                'id' => 'TRX001',
                'tanggal' => '2026-01-03',
                'kasir' => 'Kasir A',
                'total' => 50000,
                'tipe' => 'masuk',
                'keterangan' => 'Penjualan'
            ],
            [
                'id' => 'TRX002',
                'tanggal' => '2026-01-04',
                'kasir' => 'Kasir B',
                'total' => 75000,
                'tipe' => 'masuk',
                'keterangan' => 'Penjualan'
            ],
            [
                'id' => 'TRX003',
                'tanggal' => '2026-01-04',
                'kasir' => '-',
                'total' => 20000,
                'tipe' => 'keluar',
                'keterangan' => 'Penarikan Saldo'
            ],
        ];

        // Hitung Ringkasan
        $totalMasuk = 0;
        $totalKeluar = 0;
        foreach ($transaksi as $t) {
            if ($t['tipe'] == 'masuk') {
                $totalMasuk += $t['total'];
            } else {
                $totalKeluar += $t['total'];
            }
        }

        $data = [
            'title' => 'Transaksi',
            'transaksi' => $transaksi,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'totalTransaksi' => count($transaksi)
        ];

        return view('admin/transaksi', $data);
    }
}
