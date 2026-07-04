<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionTable extends Migration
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
            "username" => [
                "type" => "VARCHAR",
                "constraint" => 100,
                "default" => "",
            ],
            "alamat" => [
                "type" => "VARCHAR",
                "constraint" => 100,
                "default" => "",
            ],
            "total_harga" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "ongkir" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "status" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "created_at" => [
                "type" => "TIMESTAMP",
            ],
            "updated_at" => [
                "type" => "TIMESTAMP",
            ],
        ]);

        $this->forge->addPrimaryKey("id");

        $this->forge->createTable("transactions");
    }

    public function down()
    {
        $this->forge->dropTable("transactions");
    }
}
