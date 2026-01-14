<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Cart extends BaseController
{
    public function add($id)
    {
        $model = new ProdukModel();
        $produk = $model->find($id);

        if (!$produk) {
            return redirect()->back();
        }

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id'    => $produk['id'],
                'nama'  => $produk['nama'],
                'harga' => $produk['harga'],
                'qty'   => 1
            ];
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart');
    }

    public function index()
    {
        $data['cart'] = session()->get('cart') ?? [];
        return view('cart/index', $data);
    }
}