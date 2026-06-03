<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run()
    {
        $data = [];

        for ($i = 1; $i <= 30; $i++) {
            $data[] = [
                'title'   => 'Post Title ' . $i,
                'content' => 'This is the content of post number ' . $i . '. Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        $this->db->table('posts')->insertBatch($data);
    }
}