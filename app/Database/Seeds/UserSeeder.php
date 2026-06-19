<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = [
            "username" => "admin",
            "password" => md5("admin123"),
            "role" => "admin",
        ];

        $user = [
            "username" => "user01",
            "password" => md5("user123"),
            "role" => "user",
        ];

        $this->db->table("users")->insert($admin);
        $this->db->table("users")->insert($user);
    }
}
