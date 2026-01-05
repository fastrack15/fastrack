<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTable extends Migration
{
    public function up()
    {
        $this->forge->dropTable('tbl_data_ruas', true);
    }

    public function down() {}
}
