<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        //
        $data =[
            [
                'role_id' =>1,
                'role_name' => 'reader'
            ],
            [
                'role_id' =>2,
                'role_name' => 'librarian'
            ]
        ];
        $this->db->table('roles')->insertBatch($data);
    }
}
