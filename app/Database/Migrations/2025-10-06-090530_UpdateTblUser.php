<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTblUser extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tbl_user', [
            'selected_ruas' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'role' // Menambahkan kolom setelah kolom 'role'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tbl_user', 'selected_ruas');
    }
}
