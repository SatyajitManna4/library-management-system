<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ConfirmPassword extends Migration
{
    public function up()
    {
        //
        $field =[
            'confirm_password' =>[
                 'type' => 'varchar',
                'constraint' => 255,
            ]
        ];
        $this->forge->addColumn('users',$field);
    }

    public function down()
    {
        //
    }
}
