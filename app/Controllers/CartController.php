<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Cart;
use App\Models\Product;
use CodeIgniter\HTTP\ResponseInterface;

class CartController extends BaseController
{
    protected $helpers = ["form"];

    public function index()
    {
        $products = session()->get("cart") ?? [];
        $total = ["total_price" => 0];

        foreach ($products as $product) {
            $total["total_price"] += $product["price"];
        }

        return view("pages/v_keranjang", [
            "title" => "Keranjang",
            "products" => $products,
            "total" => $total,
        ]);
    }

    public function store()
    {
        $productId = $this->request->getPost("product_id");

        $cart = session()->get("cart") ?? [];

        $product = new Product()
            ->select("id, name, price, img, stock")
            ->where("id", $productId)
            ->first();

        $data = [
            "cart_id" => $productId . "-" . session()->get("auth")["id"],
            "user_id" => session()->get("auth")["id"],
            "product_id" => $productId,
            "name" => $product["name"],
            "price" => $product["price"],
            "img" => $product["img"],
            "stock" => $product["stock"],
            "qty" => 1,
        ];

        $filtered_data = array_filter($cart, function ($product) use (
            $productId,
        ) {
            return $product["cart_id"] ==
                $productId . "-" . session()->get("auth")["id"];
        });

        if (empty($filtered_data)) {
            $cart[] = $data;
        } else {
            foreach ($cart as &$product) {
                if (
                    $product["cart_id"] ==
                    $productId . "-" . session()->get("auth")["id"]
                ) {
                    if ($product["qty"] == $product["stock"]) {
                        break;
                    }
                    $product["qty"] += 1;
                }
            }
        }

        session()->set("cart", $cart);

        session()->setFlashdata("alert", [
            "type" => "success",
            "message" => "berhasil menambahkan ke keranjang",
        ]);

        return redirect()->back();
    }

    public function update($id = null)
    {
        $cart = session()->get("cart");

        foreach ($cart as &$product) {
            if ($product["cart_id"] == $id) {
                $product["qty"] = $this->request->getPost("qty");
            }
        }

        session()->set("cart", $cart);

        session()->setFlashdata("alert", [
            "type" => "success",
            "message" => "berhasil mengubah keranjang",
        ]);

        return redirect()->back();
    }

    public function destroy($id = null)
    {
        $cart = session()->get("cart");

        $new_cart = [];

        foreach ($cart as $product) {
            if ($product["cart_id"] != $id) {
                $new_cart[] = $product;
            }
        }

        session()->set("cart", $new_cart);

        session()->setFlashdata("alert", [
            "type" => "success",
            "message" => "berhasil menghapus item dari keranjang",
        ]);

        return redirect()->back();
    }

    public function clear()
    {
        session()->remove("cart");

        session()->setFlashdata("alert", [
            "type" => "success",
            "message" => "berhasil membersihkan keranjang",
        ]);

        return redirect()->back();
    }
}
