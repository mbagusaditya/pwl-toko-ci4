<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            "id" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "auto_increment" => true,
            ],
            "name" => [
                "type" => "VARCHAR",
                "constraint" => 100,
                "null" => false,
            ],
            "price" => [
                "type" => "DECIMAL",
                "constraint" => "10,2",
                "null" => false,
            ],
            "stock" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => false,
                "null" => false,
            ],
            "img" => [
                "type" => "VARCHAR",
                "constraint" => 255,
                "null" => false,
            ],
        ]);

        $this->forge->addPrimaryKey("id");

        $this->forge->createTable("products");
    }

    public function down()
    {
        $this->forge->dropTable("products");
    }
}
