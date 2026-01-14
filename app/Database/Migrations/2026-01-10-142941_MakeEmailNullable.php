<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeEmailNullable extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('users', [
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
        ]);
    }
}
