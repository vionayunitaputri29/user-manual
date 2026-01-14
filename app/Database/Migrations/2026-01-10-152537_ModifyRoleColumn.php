<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyRoleColumn extends Migration
{
    public function up()
    {
        // 1. Ubah tipe kolom role jadi VARCHAR agar fleksibel (tidak terbatas ENUM)
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => 'user',
            ],
        ]);

        // 2. Perbaiki data yang error (role kosong)
        // Kita set manual yang username-nya mengandung 'kasir' jadi role 'kasir'
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        
        $builder->where('username LIKE', '%kasir%')
                ->update(['role' => 'kasir']);
    }

    public function down()
    {
        // Kembalikan ke ENUM (Opsional, tapi sebaiknya VARCHAR saja seterusnya)
        // Tidak perlu di-revert agar data aman.
    }
}
