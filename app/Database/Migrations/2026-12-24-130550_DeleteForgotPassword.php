<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DeleteForgotPassword extends Migration
{
    public function up()
    {
        //
        $this->forge->dropColumn('users', 'confirm_password' );

    }

    public function down()
    {
        //
         $this->forge->addColumn('users', [
            'confirm_password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);
    }
}
