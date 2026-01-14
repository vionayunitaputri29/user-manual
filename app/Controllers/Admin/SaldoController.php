<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class SaldoController extends BaseController
{
    public function index()
    {
        $data = [
            'saldoMasuk'  => 350000,
            'saldoKeluar' => 100000,
            'totalSaldo'  => 250000,

            'riwayat' => [
                [
                    'tanggal' => '2026-01-03',
                    'keterangan' => 'Transaksi',
                    'jenis' => 'masuk',
                    'nominal' => 50000
                ],
                [
                    'tanggal' => '2026-01-04',
                    'keterangan' => 'Beli Stok Barang',
                    'jenis' => 'keluar',
                    'nominal' => 25000
                ]
            ]
        ];

        return view('admin/saldo', $data);
    }
}
