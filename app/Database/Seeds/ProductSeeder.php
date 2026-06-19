<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                "id" => 5,
                "name" => "asus vivobook",
                "price" => 12000000.0,
                "stock" => 9,
                "img" => "1777022370_e294b3cf90fb4c26002f.jpg",
            ],
            [
                "id" => 6,
                "name" => "Mouse ignix F5",
                "price" => 300000.0,
                "stock" => 15,
                "img" => "1777022405_f87effc6f55f2ab9a277.webp",
            ],
        ];

        $this->db->table("products")->insertBatch($products);
    }
}
