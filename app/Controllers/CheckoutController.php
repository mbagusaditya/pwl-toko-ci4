<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Cart;
use App\Models\Product;
use CodeIgniter\HTTP\ResponseInterface;

class CheckoutController extends BaseController
{
    public function store()
    {
        $userId = session()->get("auth")["id"];

        $products = new Cart()
            ->where("user_id", $userId)
            ->select("products.*, carts.amount as amount, carts.id as cart_id")
            ->join("products", "products.id = carts.product_id")
            ->findAll();

        foreach ($products as $product) {
            if ($product["amount"] <= $product["stock"]) {
                new Product()->save([
                    "stock" => $product["stock"] - $product["amount"],
                    "id" => $product["id"],
                ]);
            }
        }

        session()->setFlashdata("alert", [
            "type" => "success",
            "message" => "berhasil checkout",
        ]);

        return redirect()->back();
    }
}
