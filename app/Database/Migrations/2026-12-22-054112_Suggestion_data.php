<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Suggestion_data extends Migration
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
                    'null' => false,

                ],

                'book_publisher' =>[
                    'type' => 'varchar',
                    'constraint'=>100,
                ],
                
                'book_language' => [
                    'type' => 'varchar',
                    'constraint' => 100,
                ],

                'book_author' =>[
                    'type' => 'varchar',
                    'constraint' => 100,
                ],

                'book_suggestion' =>[
                    'type' =>'TEXT',
                    'null' => true,

                ],

                'status' =>[
                    'type' => 'enum',
                    'constraint' => ['pending' , 'approved' ,'denied' ],

                    'default' => 'pending'

                ],

                'user_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                    'null' =>false, 
                ]


            ]
        );
            $this->forge->addKey('book_id', true);
            $this->forge->addForeignKey('user_id','users','user_id','CASCADE');
            $this->forge->createTable('book_suggestion');

    }

    public function down()
    {
        //
    }
}
