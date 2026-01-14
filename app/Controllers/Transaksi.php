<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Transaksi extends BaseController
{
    public function index()
    {
        $model = new TransaksiModel();
        $data['transaksi'] = $model
            ->where('user_id', session('user_id'))
            ->findAll();

        return view('transaksi/index', $data);
    }
}
