<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionDetailsTable extends Migration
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
            "transaction_id" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "product_id" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "jumlah" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "diskon" => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "default" => 0,
            ],
            "subtotal_harga" => [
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

        $this->forge->createTable("transaction_details");
    }

    public function down()
    {
        $this->forge->dropTable("transaction_details");
    }
}
