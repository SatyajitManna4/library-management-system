<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyColumnName extends Migration
{
    public function up()
    {
        //
        $field =[
            'user-email' =>[
                'name' => 'user_email',
                'type' => 'varchar',
                'constraint' =>100,
                'unique' => true,
            ]
        ];
        $this->forge->modifyColumn('users' , $field );
    }

    public function down()
    {
        //
    }
}
