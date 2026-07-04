<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Product;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    protected $helpers = ["form"];

    public function index()
    {
        $products = new Product()->findAll();

        return view("pages/v_product", [
            "title" => "Produk",
            "products" => $products,
        ]);
    }
}
