<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TodoSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'task' => 'Sample Task',
            'is_completed' => false,
        ];

        // Using Query Builder
        $query = $this->db->table('todos')->insert($data);
    }
}
