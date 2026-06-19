<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCartsTable extends Migration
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
            "user_id" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "null" => false,
            ],
            "product_id" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "null" => false,
            ],
            "amount" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
        ]);

        $this->forge->addPrimaryKey("id");

        $this->forge->addForeignKey("user_id", "users", "id");
        $this->forge->addForeignKey("product_id", "products", "id");

        $this->forge->createTable("carts");
    }

    public function down()
    {
        $this->forge->dropTable("carts");
    }
}
