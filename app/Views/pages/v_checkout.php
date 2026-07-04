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
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3 class="fs-5 fw-bold text-primary">Form Checkout</h3>
            </div>
            <div class="card-content pb-3">
                <?= form_open("/checkout") ?>
                <div class="row">
                    <div class="col-md-6">
                        <?= form_hidden(
                            "username",
                            session()->get("auth.username"),
                        ) ?>
                        <input type="hidden" name="total_harga" value="" id="total_harga" />

                        <div class="col-12">
                            <?= form_label("Nama", "nama", [
                                "class" => "form-label",
                            ]) ?>
                            <?= form_input(
                                [
                                    "name" => "nama",
                                    "id" => "nama",
                                    "class" => "form-control",
                                    "readonly" => true,
                                ],
                                session()->get("auth.username") ?? "",
                            ) ?>
                        </div>

                        <div class="col-12">
                            <?= form_label("Alamat", "alamat", [
                                "class" => "form-label",
                            ]) ?>
                            <?= form_input(
                                [
                                    "name" => "alamat",
                                    "id" => "alamat",
                                    "class" => "form-control",
                                ],
                                "",
                            ) ?>
                        </div>

                        <div class="col-12">
                            <?= form_label("Kelurahan", "kelurahan", [
                                "class" => "form-label",
                            ]) ?>
                            <?= form_dropdown("kelurahan", [], "", [
                                "id" => "kelurahan",
                                "class" => "form-control",
                            ]) ?>
                        </div>

                        <div class="col-12">
                            <?= form_label("Layanan", "layanan", [
                                "class" => "form-label",
                            ]) ?>

                            <?= form_dropdown("layanan", [], "", [
                                "id" => "layanan",
                                "class" => "form-control",
                            ]) ?>
                        </div>

                        <div class="col-12">
                            <?= form_label("Ongkir", "ongkir", [
                                "class" => "form-label",
                            ]) ?>
                            <?= form_input(
                                [
                                    "name" => "ongkir",
                                    "id" => "ongkir",
                                    "class" => "form-control",
                                    "readonly" => true,
                                ],
                                "",
                            ) ?>
                        </div>

                        <div class="col-12 mt-4">
                            <?= form_submit("submit", "Buat Pesanan", [
                                "class" => "btn btn-primary",
                            ]) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <table class="table">
                          <thead>
                              <tr>
                                  <th scope="col">Nama</th>
                                  <th scope="col">Harga</th>
                                  <th scope="col">Jumlah</th>
                                  <th scope="col">Sub Total</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php if (!empty($items)):
                                  foreach ($items as $index => $item): ?>
                                      <tr>
                                          <td><?= $item["name"] ?></td>
                                          <td><?= "Rp. " .
                                              $item["price"] ?></td>
                                          <td><?= $item["qty"] ?></td>
                                          <td></?= number_to_currency(
                                              $item["price"] * $item["qty"],
                                              "IDR",
                                          ) ?></td>
                                      </tr>
                              <?php endforeach;
                              endif; ?>
                              <tr>
                                  <td colspan="2"></td>
                                  <td>Subtotal</td>
                                  <td><span id="total"><?= "Rp. " .
                                      $subtotal ?></span></td>
                              </tr>
                              <tr>
                                  <td colspan="2"></td>
                                  <td>Total</td>
                                  <td><span id="total"><?= "Rp. " .
                                      $subtotal ?></span></td>
                              </tr>
                          </tbody>
                        </table>
                    </div>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section("script") ?>
<script type="text/javascript">
$(document).ready(function() {
  let ongkir = 0;
  let subtotal = <?= $subtotal ?>;
  hitungTotal();

  function hitungTotal() {
      let total = subtotal + ongkir;

      $("#ongkir").val(ongkir);
      $("#subtotal").text(`IDR ${total.toLocaleString('id-ID')}`);
      $("#total_harga").val(total);
  }

	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3,
		ajax: {
          url: '<?= site_url("ajax/destinations") ?>',
          dataType: 'json',
          delay: 300,
          data: function(params) {
              return {
                  q: params.term
              };
          },
          processResults: function(data) {
              return data;
          },
          cache: true
      }
   	});

	$("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal();

        $.ajax({
            url: '<?= site_url("ajax/costs") ?>',
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) {
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });

	$("#layanan").on('change', function() {
        ongkir = parseInt($(this).val());
        hitungTotal();
    });
});
</script>
<?= $this->endSection() ?>
