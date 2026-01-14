<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $allowedFields = ['user_id', 'total', 'status'];

    // Grafik Bulanan (ADMIN)
    public function transaksiBulanan($tahun)
    {
        return $this->select("MONTH(created_at) AS bulan, COUNT(*) AS total")
                    ->where('YEAR(created_at)', $tahun)
                    ->groupBy('MONTH(created_at)')
                    ->orderBy('bulan', 'ASC')
                    ->findAll();
    }

    // Grafik Mingguan (USER)
    public function transaksiMingguan()
    {
        return $this->select("DAYNAME(created_at) AS hari, COUNT(*) AS total")
                    ->where('created_at >=', date('Y-m-d', strtotime('-7 days')))
                    ->groupBy('DAYNAME(created_at)')
                    ->findAll();
    }

    // Grafik Kasir (role-based)
    public function transaksiKasir($userId, $tahun)
    {
        return $this->select("MONTH(created_at) AS bulan, COUNT(*) AS total")
                    ->where('user_id', $userId)
                    ->where('YEAR(created_at)', $tahun)
                    ->groupBy('MONTH(created_at)')
                    ->orderBy('bulan', 'ASC')
                    ->findAll();
    }
}
