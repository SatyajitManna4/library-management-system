<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class Addcoloumn extends Migration
{
    public function up()
    {
        //
        $field =[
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
                'default'=> new RawSql('CURRENT_TIMESTAMP'),
            ],
        ];
        $this->forge->addColumn('book_suggestion',$field);

    }

    public function down()
    {
        //
    }
}
