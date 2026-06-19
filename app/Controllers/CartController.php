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
        // $products = new Cart()
        //     ->where("user_id", session()->get("auth")["id"])
        //     ->select(
        //         "products.*, carts.user_id as user_id, carts.amount as amount, carts.id as cart_id",
        //     )
        //     ->join("products", "products.id = carts.product_id")
        //     ->findAll();

        // $total = new Cart()
        //     ->where("user_id", session()->get("auth")["id"])
        //     ->select("SUM(products.price * carts.amount) as total_price")
        //     ->join("products", "products.id = carts.product_id")
        //     ->findAll();

        $products = session()->get("cart") ?? [];
        $total = ["total_price" => 0];

        foreach ($products as $product) {
            $total["total_price"] += $product["price"];
        }

        return view("v_keranjang", [
            "title" => "Keranjang",
            "products" => $products,
            "total" => $total,
        ]);
    }

    public function store()
    {
        // $cart = new Cart();

        // $oldCart = $cart
        //     ->where("user_id", session()->get("auth")["id"])
        //     ->where("product_id", $productId)
        //     ->find();

        // if (count($oldCart) > 0) {
        //     $oldCart = $oldCart[0];

        //     $product = new Product()
        //         ->select("products.stock as stock")
        //         ->find($productId);

        //     if (((int) $oldCart["amount"]) + 1 > (int) $product["stock"]) {
        //         session()->setFlashdata("alert", [
        //             "type" => "error",
        //             "message" => "stok produk tidak mencukupi",
        //         ]);

        //         return redirect()->back();
        //     }

        //     $cart->save([
        //         "id" => $oldCart["id"],
        //         "amount" => ((int) $oldCart["amount"]) + 1,
        //     ]);

        //     session()->setFlashdata("alert", [
        //         "type" => "success",
        //         "message" => "berhasil menambahkan ke keranjang",
        //     ]);

        //     return redirect()->back();
        // }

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

        // if ($cart->save($data)) {

        // session()->setFlashdata("alert", [
        //     "type" => "error",
        //     "message" => "gagal menambahkan ke keranjang",
        // ]);

        // return redirect()->back();
    }

    public function update($id = null)
    {
        // $cart = new Cart();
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

        // $data = [
        //     "id" => $id,
        //     "amount" => $this->request->getPost("amount"),
        // ];

        // if ($cart->save($data)) {

        // }

        // session()->setFlashdata("alert", [
        //     "type" => "error",
        //     "message" => "gagal mengubah keranjang",
        // ]);

        // return redirect()->back();
    }

    public function destroy($id = null)
    {
        // $cart = new Cart();

        // if ($cart->delete($id)) {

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
        // }

        // session()->setFlashdata("alert", [
        //     "type" => "error",
        //     "message" => "gagal menghapus item dari keranjang",
        // ]);

        // return redirect()->back();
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
