<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RoleData extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
             'role_id'=> [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
             ],

             'role_name' =>[
                'type' => 'enum',
                'constraint' => ['reader','librarian'],

             ],

        ]);
        $this->forge->addKey('role_id',true);
        $this->forge->createTable('roles');
       
    }

    public function down()
    {
        //
        $this->forge->dropTable('roles');
    }
}
