<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Suggestion-data extends Migration
{
    public function up()
    {
        //
        $this->forge->addField(
            [
                'book_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                    'auto_increment' => true,
                ],

                'book_name' =>[
                    'type' => 'varchar',
                    'constraint' => 100,
                    'null' =>
                ]
            ]
        );
    }

    public function down()
    {
        //
    }
}
