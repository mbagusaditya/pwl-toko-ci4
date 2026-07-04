<?= $this->extend("layouts/app") ?>

<?= $this->section("app") ?>

<div class="pagetitle">
  <h1><?= $title ?></h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
      <li class="breadcrumb-item active">Products</li>
    </ol>
  </nav>
</div>

<?php if (session()->getFlashdata("alert")): ?>
<div class="alert alert-<?= session()->getFlashData("alert")["type"] === "error"
    ? "danger"
    : "success" ?> mb-4">
    <?= session()->getFlashData("alert")["message"] ?>
</div>
<?php endif; ?>

<div class="">
    <?php if (session()->get("auth")["role"] === "admin"): ?>
    <a href="/products/create" class="btn btn-primary mb-3">
        <i class="bi bi-plus"></i>
        Tambah produk
    </a>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="/images/products/<?= $product[
                        "img"
                    ] ?>" class="card-img-top" style="aspect-ratio: 16/9; object-fit: cover; object-position: center;" alt="...">

                    <div class="card-body">
                        <h5 class="card-title">
                            <?= $product["name"] ?>
                        </h5>

                        <p class="card-text">
                            Rp. <?= $product["price"] ?>
                        </p>
                    </div>

                    <?php if (session()->get("auth")["role"] === "user"): ?>
                    <div class="card-footer justify-content-between align-items-center d-flex gap-3">
                        <p class="m-0">
                            Stok: <?= $product["stock"] ?>
                        </p>

                        <?= form_open("/keranjang") ?>
                            <?= form_hidden(
                                "product_id",
                                (string) $product["id"],
                            ) ?>

                            <button class="btn btn-primary btn-sm" type="submit">
                                <i class="bi bi-cart-plus"></i>
                                tambah ke keranjang
                            </button>
                        <?= form_close() ?>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->get("auth")["role"] === "admin"): ?>
                        <div class="card-footer justify-content-end d-flex gap-3">
                            <a href="/products/<?= $product[
                                "id"
                            ] ?>/edit" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <?= form_open(
                                "/products/" . $product["id"],
                                [
                                    "method" => "post",
                                    "onsubmit" => "return confirm('yakin?')",
                                ],
                                ["_method" => "DELETE"],
                            ) ?>
                                <button class="btn btn-outline-danger btn-sm" type="submit">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?= form_close() ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
