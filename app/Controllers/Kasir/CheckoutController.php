<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\TransactionItemModel;

class CheckoutController extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        // Proteksi role
        if (session()->get('role') !== 'kasir') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Kasir - Checkout',
            'produk' => $this->produkModel->findAll() // Untuk search manual
        ];

        return view('kasir/checkout', $data);
    }

    // Method untuk handle proses transaksi
    public function proses()
    {
        // Proteksi role
        if (session()->get('role') !== 'kasir') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $cart = $this->request->getJSON(true);
        if (empty($cart)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Keranjang kosong']);
        }

        $transaksiModel = new TransaksiModel();
        $itemModel = new TransactionItemModel();
        $db = \Config\Database::connect();

        $db->transStart();

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $transaksiId = $transaksiModel->insert([
            'user_id' => session('user_id'), // Kasir acting as the transaction owner for now
            'total'   => $total,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        foreach ($cart as $item) {
            $itemModel->insert([
                'transaksi_id' => $transaksiId,
                'produk_id'    => $item['id'],
                'harga'        => $item['harga'],
                'qty'          => $item['qty']
            ]);

            // Kurangi stok
            $this->produkModel->where('id', $item['id'])->set('stok', 'stok - ' . $item['qty'], false)->update();
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal memproses transaksi']);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Transaksi berhasil']);
    }

    public function getByBarcode($barcode)
    {
        $produk = $this->produkModel->where('barcode', $barcode)->first();
        if ($produk) {
            return $this->response->setJSON(['success' => true, 'data' => $produk]);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Produk tidak ditemukan']);
    }
}
