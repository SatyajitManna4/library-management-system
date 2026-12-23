<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeUsersDeletedAtNullable extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'deleted_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => null,
            ],
        ]);

        $this->db->table('users')->update(['deleted_at' => null]);
    }

    public function down()
    {
        $this->db->query('UPDATE `users` SET `deleted_at` = CURRENT_TIMESTAMP WHERE `deleted_at` IS NULL');

        $this->forge->modifyColumn('users', [
            'deleted_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => false,
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
    }
}
