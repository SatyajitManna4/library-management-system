<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NewAddColumnReason extends Migration
{
    public function up()
    {
        //
        $field =[
            'reason' => [
                'type' => 'TEXT',
                'default' => null,
                'null' => true,
            ]
        ];
        $this->forge->addColumn('book_suggestion' , $field);
        
    }

    public function down()
    {
        //
    }
}
