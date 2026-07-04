<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use CodeIgniter\HTTP\ResponseInterface;

class CheckoutController extends BaseController
{
    protected $helpers = ["form"];

    public function index()
    {
        $items = session()->get("cart");

        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += $item["price"] * $item["qty"];
        }

        return view("pages/v_checkout", [
            "title" => "Checkout",
            "items" => $items,
            "subtotal" => $subtotal,
        ]);
    }

    public function store()
    {
        $cartItems = session()->get("cart");

        if (empty($cartItems)) {
            return redirect()->back();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $subtotal = 0;

        foreach ($cartItems as $item) {
            $subtotal += $item["qty"] * $item["price"];
        }

        $ongkir = (int) $this->request->getPost("ongkir");

        $transaction = [
            "username" => $this->request->getPost("username"),
            "alamat" => $this->request->getPost("alamat"),
            "ongkir" => $ongkir,
            "total_harga" => $subtotal + $ongkir,
            "status" => 0,
        ];

        // insert transaction
        if (!new Transaction()->insert($transaction)) {
            $db->transRollback();
            return redirect()->back()->with("error", "Gagal membuat transaksi");
        }

        $transactionId = new TransactionDetail()->getInsertID();

        // insert transaction detail
        foreach ($cartItems as $item) {
            new TransactionDetail()->insert([
                "transaction_id" => $transactionId,
                "product_id" => $item["product_id"],
                "jumlah" => $item["qty"],
                "diskon" => 0,
                "subtotal_harga" => $item["qty"] * $item["price"],
            ]);
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with("error", "Gagal membuat transaksi");
        }

        //hapus session keranjang belanja
        session()->remove("cart");
        return redirect()->to(base_url());
    }
}
