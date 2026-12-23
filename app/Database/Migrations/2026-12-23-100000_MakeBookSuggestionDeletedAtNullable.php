<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class MakeBookSuggestionDeletedAtNullable extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('book_suggestion', [
            'deleted_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => null,
            ],
        ]);

        $this->db->table('book_suggestion')->update(['deleted_at' => null]);
    }

    public function down()
    {
        $this->db->query('UPDATE `book_suggestion` SET `deleted_at` = CURRENT_TIMESTAMP WHERE `deleted_at` IS NULL');

        $this->forge->modifyColumn('book_suggestion', [
            'deleted_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => false,
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
    }
}
