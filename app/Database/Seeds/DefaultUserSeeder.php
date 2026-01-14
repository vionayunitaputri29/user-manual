<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DefaultUserSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insert([
            'username' => 'kasir',
            'password' =>password_hash('kasir123', PASSWORD_DEFAULT),
            'role'     => 'kasir',
        ]);
    }
}