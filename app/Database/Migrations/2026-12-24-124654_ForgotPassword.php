<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ForgotPassword extends Migration
{
    public function up()
    {
        //
       
        // $this->forge->addColumn('users' , $field);
        $this->forge->dropColumn('users', ['reset_token', 'reset_expires']);
    }

    public function down()
    {
        //
         $field =[
            'reset_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'user_password',
            ],
            'reset_expires' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'reset_token',
            ],
        ];
           $this->forge->addColumn('users', $field);
    }
}
