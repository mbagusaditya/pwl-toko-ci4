<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Cart;
use App\Models\Product;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    public function __construct()
    {
        helper("form");
    }

    public function create()
    {
        return view("pages/admin/products/create", [
            "title" => "Tambah produk baru",
        ]);
    }

    public function store()
    {
        $rules = [
            "name" => "required",
            "price" => "required",
            "stock" => "required",
            "img" => "uploaded[img]",
        ];

        $data = $this->request->getPost();

        if (!$this->validateData($data, $rules)) {
            session()->setFlashdata("alert", [
                "type" => "error",
                "message" => "validasi gagal",
            ]);

            return redirect()->back()->withInput();
        }

        $img = $this->request->getFile("img");
        $filename = $img->getRandomName();

        if (!$img->hasMoved()) {
            $img->move(FCPATH . "images/products", $filename);
        }

        $newData = [
            "name" => $this->request->getPost("name"),
            "price" => $this->request->getPost("price"),
            "stock" => $this->request->getPost("stock"),
            "img" => $filename,
        ];

        $product = new Product();

        if ($product->save($newData)) {
            session()->setFlashdata("alert", [
                "type" => "success",
                "message" => "berhasil menambahkan produk baru",
            ]);

            return redirect()->back();
        }

        session()->setFlashdata("alert", [
            "type" => "error",
            "message" => "gagal menambahkan produk baru",
        ]);

        return redirect()->back()->withInput();
    }

    public function edit($id = null)
    {
        $product = new Product()->find($id);

        return view("pages/admin/products/edit", [
            "title" => "Tambah produk baru",
            "product" => $product,
        ]);
    }

    public function update($id)
    {
        $rules = [
            "name" => "required",
            "price" => "required",
            "stock" => "required",
        ];

        $data = $this->request->getPost();

        if (!$this->validateData($data, $rules)) {
            session()->setFlashdata("alert", [
                "type" => "error",
                "message" => "validasi gagal",
            ]);

            return redirect()->back()->withInput();
        }

        $img = $this->request->getFile("img");
        $filename = null;

        if ($img->isValid()) {
            $filename = $img->getRandomName();

            if (!$img->hasMoved()) {
                $img->move(FCPATH . "images/products", $filename);
            }
        }

        $newData = [
            "id" => $id,
            "name" => $this->request->getPost("name"),
            "price" => $this->request->getPost("price"),
            "stock" => $this->request->getPost("stock"),
            "img" => $filename,
        ];

        if ($newData["img"] === null) {
            unset($newData["img"]);
        }

        $product = new Product();

        if ($product->save($newData)) {
            session()->setFlashdata("alert", [
                "type" => "success",
                "message" => "berhasil mengubah produk",
            ]);

            return redirect()->back();
        }

        session()->setFlashdata("alert", [
            "type" => "error",
            "message" => "gagal mengubah produk",
        ]);

        return redirect()->back()->withInput();
    }

    public function destroy($id = null)
    {
        new Cart()->where("product_id", $id)->delete();

        if (new Product()->delete($id)) {
            session()->setFlashdata("alert", [
                "type" => "success",
                "message" => "berhasil menghapus produk",
            ]);

            return redirect()->back();
        }

        session()->setFlashdata("alert", [
            "type" => "error",
            "message" => "gagal menghapus produk",
        ]);

        return redirect()->back();
    }
}
