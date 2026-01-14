<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionItemModel extends Model
{
    protected $table = 'transaction_items';
    protected $allowedFields = [
        'transaksi_id',
        'produk_id',
        'harga',
        'qty'
    ];
    protected $returnType = 'array';
}