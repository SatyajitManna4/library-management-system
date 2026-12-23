<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameColumn extends Migration
{
    public function up()
    {
        //
        $field = [
            'status' => [
                'name'       => 'book_status',
                'type'       => 'ENUM',
                'constraint' => ['pending','approved','denied'],
                'default' => 'pending',
                'null'       => false,
            ],
        ];

        $this->forge->modifyColumn('book_suggestion', $field);
    }

    public function down()
    {
        //
    }
}
