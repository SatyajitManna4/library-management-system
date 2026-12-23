<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class UserData extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'user_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,

            ],

            'user_name' =>[
                'type' => 'varchar',
                'constraint'=>100,
            ],

            'user-email' =>[
                'type' => 'varchar',
                'constraint' =>100,
                'unique' => true,
            ],

            'user_password' => [
                'type' => 'varchar',
                'constraint' => 255,

            ],

            'created_at' =>[
                'type'=>'TIMESTAMP',
                'default'=> new RawSql('CURRENT_TIMESTAMP'),
                
            ],

            'updated_at' =>[
                'type'=>'TIMESTAMP',
                'default'=> new RawSql('CURRENT_TIMESTAMP'),
            ],

            'deleted_at' =>[
               'type'=>'TIMESTAMP',
               'null'=> true,
               'default'=> null,
            ],

            'role_id' =>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' =>false,
            ] 

        ]);
        $this->forge->addKey('user_id',true);
        $this->forge->addForeignKey('role_id','roles','role_id','CASCADE');
        $this->forge->createTable('users');
    }

    public function down()
    {
        //
        $this->forge->dropTable('users');
    }
}
