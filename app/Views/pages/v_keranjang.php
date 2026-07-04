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
        <?php if (empty($products)): ?>
        <div class="d-flex flex-column align-items-center">
            <i class="bi bi-cart-x" style="font-size: 16vh"></i>
            <h5>Keranjang tidak ada isinya</h5>
        </div>
        <?php else: ?>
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
                                Subtotal: Rp. <?= $product["price"] *
                                    $product["qty"] ?>
                            </p>

                            <?php if (
                                session()->get("auth")["role"] === "user"
                            ): ?>
                                    <div class="d-flex gap-2">
                                        <?= form_open(
                                            "/keranjang/" . $product["cart_id"],
                                            [
                                                "method" => "post",
                                                "class" =>
                                                    "justify-content-between flex-grow-1 d-flex",
                                            ],
                                            ["_method" => "PUT"],
                                        ) ?>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-outline-primary btn-sm product-minus" type="button" onclick="minusProduct(
                                                    <?= $product[
                                                        "product_id"
                                                    ] ?>, <?= $product[
    "qty"
] ?>)">
                                                    <i class="bi bi-dash"></i>
                                                </button>

                                                <?= form_input([
                                                    "name" => "qty",
                                                    "class" =>
                                                        "form-control text-center",
                                                    "id" =>
                                                        "product-qty-" .
                                                        $product["product_id"],
                                                    "value" =>
                                                        old("qty") ??
                                                        $product["qty"],
                                                    "style" => "width: 4rem",
                                                ]) ?>

                                                <button class="btn btn-outline-primary btn-sm product-plus" type="button" onclick="plusProduct(<?= $product[
                                                    "product_id"
                                                ] ?>, <?= $product[
    "stock"
] ?>)">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>


                                            <button class="btn btn-primary btn-sm" type="submit">
                                                save
                                            </button>
                                        <?= form_close() ?>

                                        <?= form_open(
                                            "/keranjang/" . $product["cart_id"],
                                            [
                                                "method" => "post",
                                                "class" => "d-flex",
                                                "onsubmit" =>
                                                    "return confirm('yakin?')",
                                            ],
                                            ["_method" => "DELETE"],
                                        ) ?>
                                            <button class="btn btn-outline-danger btn-sm" type="submit">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?= form_close() ?>
                                    </div>

                                    <div class="d-flex justify-content-between mt-2">
                                    <small>
                                        Sisa stok: <?= $product["stock"] ?>
                                    </small>

                                    <small>
                                        Harga: Rp. <?= $product["price"] ?>
                                    </small>
                                    </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <hr>

    <div class="d-flex justify-content-between">
        <h4>Total:</h4>

        <span>Rp. <?= $total["total_price"] ?></span>
    </div>

    <div class="d-flex justify-content-end gap-3">
        <?= form_open(
            "/keranjang",
            ["method" => "post"],
            ["_method" => "DELETE"],
        ) ?>
        <button class="btn btn-danger" type="submit">
            Bersihkan
        </button>
        <?= form_close() ?>

        <?= form_open("/checkout") ?>
        <button class="btn btn-primary" type="submit">
            Checkout
        </button>
        <?= form_close() ?>
    </div>
</div>

<script>
function minusProduct(id) {
  const input = document.querySelector(`#product-qty-${id}`);

  if (parseInt(input.value) === 1) return;

  input.value = parseInt(input.value) - 1;
}

function plusProduct(id, stock) {
  const input = document.querySelector(`#product-qty-${id}`);

  if (parseInt(input.value) === stock) return;

  input.value = parseInt(input.value) + 1;
}

</script>

<?= $this->endSection() ?>
