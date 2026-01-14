<?php

namespace App\Models;

use CodeIgniter\Model;

class SaldoModel extends Model
{
    protected $table = 'saldo';
    protected $allowedFields = ['user_id', 'total'];
    protected $returnType = 'array';
}