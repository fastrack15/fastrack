<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableNamaRuas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'kode_ruas' => [
                'type' => 'VARCHAR',
                'constraint' => 5,
            ],
            'nama_ruas' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('tbl_nama_ruas');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_nama_ruas');
    }
}
