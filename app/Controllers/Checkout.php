<?php

namespace App\Controllers;

use App\Models\SaldoModel;
use App\Models\TransaksiModel;
use App\Models\TransactionItemModel;

class Checkout extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart');

        if (empty($cart)) {
            return redirect()->to('/cart');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $saldoModel = new SaldoModel();
        $saldo = $saldoModel->where('user_id', session('user_id'))->first();

        if (!$saldo || $saldo['saldo'] < $total) {
            return redirect()->to('/cart')->with('error', 'Saldo tidak cukup');
        }

        // Kurangi saldo
        $saldoModel->update($saldo['id'], [
            'saldo' => $saldo['saldo'] - $total
        ]);

        // Simpan transaksi
        $transaksiModel = new TransaksiModel();
        $transaksiId = $transaksiModel->insert([
            'user_id' => session('user_id'),
            'total'   => $total
        ]);

        // Simpan detail transaksi
        $itemModel = new TransactionItemModel();
        foreach ($cart as $item) {
            $itemModel->insert([
                'transaksi_id' => $transaksiId,
                'produk_id'    => $item['id'],
                'harga'        => $item['harga'],
                'qty'          => $item['qty']
            ]);
        }

        session()->remove('cart');

        return redirect()->to('/transaksi');
    }
}
