<?= $this->extend("layouts/app") ?>

<?= $this->section("app") ?>

<div class="pagetitle mb-3">
  <h1><?= $title ?></h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="/products">Produk</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<?php if (session()->getFlashdata("alert")): ?>
<div class="alert alert-<?= session()->getFlashData("alert")["type"] === "error"
    ? "danger"
    : "success" ?> mb-4">
    <?= session()->getFlashData("alert")["message"] ?>

    <?= validation_list_errors() ?>
</div>
<?php endif; ?>

<div class="">
    <?= form_open_multipart(
        "/products/" . $product["id"],
        [
            "class" => "row g-3 needs-validation",
            "method" => "post",
        ],
        [
            "_method" => "PUT",
        ],
    ) ?>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="product-name" class="form-label">Nama produk</label>
            <?= form_input(
                [
                    "name" => "name",
                    "class" => "form-control",
                    "id" => "product-name",
                    "placeholder" => "Nama produk",
                    "value" => $product["name"] ?? old("name"),
                ],
                type: "text",
            ) ?>
        </div>

        <div class="col-md-6 mb-3">
            <label for="product-price" class="form-label">Harga produk</label>
            <div class="input-group has-validation">
                <span class="input-group-text" id="prefix-price">Rp</span>
                <?= form_input(
                    [
                        "name" => "price",
                        "class" => "form-control",
                        "id" => "product-price",
                        "placeholder" => "Harga produk",
                        "aria-describedby" => "prefix-price",
                        "value" => $product["price"] ?? old("price"),
                    ],
                    type: "number",
                ) ?>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label for="product-stock" class="form-label">Stok awal produk</label>
            <?= form_input(
                [
                    "name" => "stock",
                    "class" => "form-control",
                    "id" => "product-stock",
                    "placeholder" => "Stok awal produk",
                    "value" => $product["stock"] ?? old("stock"),
                ],
                type: "number",
            ) ?>
        </div>

        <div class="col-md-6 mb-3">
            <label for="product-img" class="form-label">Gambar produk</label>
            <?= form_input(
                [
                    "name" => "img",
                    "class" => "form-control",
                    "id" => "product-img",
                    "placeholder" => "Gambar produk",
                ],
                type: "file",
            ) ?>
        </div>

        <div class="col-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
