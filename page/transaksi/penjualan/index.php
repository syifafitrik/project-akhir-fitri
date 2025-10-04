<?php
// Check login / belum login
include_once('./../../../_helper/config.php');
include_once($site_directory . '/_helper/database.php');

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: $site_address/login.php");
}

// Init page
include_once($site_directory . '/_layout/components/head.php');
$current_page = 'order';


// Data produk
$q = $db->query("
    SELECT *
    FROM produk
    ORDER BY updated_at DESC
");
$produk = $q->fetch_all(1); // 1 => MYSQLI_ASSOC

// Data customer
$q = $db->query("
    SELECT customer_id, nama
    FROM customers
    ORDER BY customer_id DESC
");
$customer = $q->fetch_all(1); // 1 => MYSQLI_ASSOC

?>


<body class="sb-nav-fixed">
    <?php include_once($site_directory . '/_layout/components/sidebar_fix.php'); ?>
    <?php include_once($site_directory . '/_layout/components/navbar.php'); ?>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark show" id="sidenavAccordion">
                <div class="px-3 bg-success">
                    <?php include_once($site_directory . '/_layout/components/user_menu.php'); ?>
                </div>
                <?php include_once($site_directory . '/_layout/components/sidebar.php'); ?>
            </nav>
        </div>
        <div class="offcanvas-backdrop sidebar-backdrop fade" id="sidebarBackdrop"></div>
        <div id="layoutSidenav_content" class="justify-content-start">
            <div class="p-3">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-row align-items-center">
                            <span class="card-title mb-0 fs-5 fw-semibold text-dark">Data Pembelian (Order)</span>
                            <div class="ms-auto">
                                <a type="button" title="Ulangi" href="" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-refresh me-1"></i>Ulangi
                                </a>
                                <button type="button" title="Bayar" onclick="selesaikan_transaksi();" class="btn btn-success btn-sm">
                                    <i class="fa-solid fa-check me-1"></i>Bayar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-row flex-wrap gap-3">
                        <div class="col-4">
                            <div class="mb-3">
                                <label for="nonota" class="form-label">Nomor Nota</label>
                                <input type="text" name="nonota" id="nonota" class="form-control form-control-sm" value="<?= ("ORD-" . date('YmdHis')) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Customer<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="nama" id="nama" class="form-select form-select-sm">
                                        <option value=""></option>
                                        <?php
                                        foreach ($customer as $cus) {
                                            echo "<option value='" . $cus['customer_id'] . "'>" . $cus['nama'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <?php
                                    if (strtolower($_SESSION['user']['role']) == 'admin') {
                                        echo "
                                                <a class='btn btn-sm btn-primary' href='$site_address/page/master/customer' title='Tambah customer'>
                                                    <i class='fa-solid fa-plus'></i>
                                                </a>
                                            ";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex flex-column flex-wrap">
                                <label for="grandtotal" class="form-label">Total Belanja</label>
                                <input name="grandtotal" id="grandtotal" class="form-control text-end w-auto" style="font-size: 48pt;" value="Rp 0,-" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-row align-items-center">
                            <span class="card-title mb-0 fs-5 fw-semibold text-dark">List Produk (Detail Order)</span>
                            <div class="ms-auto">
                                <button type="button" id="btn_tambah" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-plus me-1"></i>Tambah Produk
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover small">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Produk</th>
                                        <th>Qty</th>
                                        <th>Harga Satuan</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="listDetail"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalProduk" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog" aria-labelledby="modalProdukId" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalProdukId">
                        List Produk
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="height: 600px; overflow: auto;">
                    <div class="container-fluid">
                        <div class="d-flex flex-row flex-wrap">
                            <?php
                            foreach ($produk as $key => $p) {
                                $data_produk = rawurlencode(json_encode($p, JSON_UNESCAPED_UNICODE));
                                if ($p['foto'] != null && $p['foto'] != '')
                                    $foto = $site_address . '/assets/uploads/produk/' . $p['foto'];
                                else
                                    $foto = "$site_address/assets/media/misc/image.png";

                                $available = true;
                                $status = "";
                                if ($p['stok'] > 10) {
                                    $status = "
                                        <div class='card-footer'>
                                            <div class='d-flex justify-content-between small'>
                                                <span class='text-muted'><i class='fa-solid fa-circle-check text-success'></i>Tersedia</span>
                                                <span class='text-muted'>Stok " . $p['stok'] . " buah</span>
                                            </div>
                                        </div>
                                    ";
                                } else if ($p['stok'] > 0) {
                                    $status = "
                                        <div class='card-footer'>
                                            <div class='d-flex justify-content-between small'>
                                                <span class='text-muted'><i class='fa-solid fa-circle-check text-warning'></i>Segera habis</span>
                                                <span class='text-muted'>Sisa " . $p['stok'] . " buah</span>
                                            </div>
                                        </div>
                                    ";
                                } else {
                                    $available = false;
                                    $status = "
                                        <div class='card-footer'>
                                            <div class='d-flex justify-content-between small'>
                                                <span class='text-muted'><i class='fa-solid fa-circle-xmark text-danger'></i>Tidak tersedia</span>
                                                <span class='text-muted'>Habis</span>
                                            </div>
                                        </div>
                                    ";
                                }

                                $x = "";
                                if ($available)
                                    $x = "btn";

                                $y = "";
                                if ($available)
                                    $y = "onclick='pilih_produk(this)' data-produk='" . $data_produk . "'";


                                echo "
                                    <div class='col-3 p-1'>
                                        <div class='card p-0 shadow-sm $x' $y>
                                            <img class='card-img-top h-150px mh-150px min-h-150px object-fit-cover' src='" . $foto . "' alt='Foto Produk' />
                                            <div class='card-body text-center'>
                                                <p class='card-text text-truncate'>" . $p['nama_produk'] . "</p>
                                            </div>
                                            $status
                                        </div>
                                    </div>
                                ";
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalBayar" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog" aria-labelledby="modalTitleId" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitleId">
                        Konfirmasikan Pembelian
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <span class="fw-bold" id="bayar_all" style="font-size: 32pt;">Rp </span>
                    </div>
                    <table class="table table-bordered table-secondary table-sm">
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Nota</td>
                            <td class="col-8 bg-light">
                                <input type="text" id="bayar_nota" class="form-control form-control-sm" disabled>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Waktu Transaksi</td>
                            <td class="col-8 bg-light">
                                <input type="text" id="bayar_waktu" class="form-control form-control-sm" value="<?= date('Y-m-d H:i:s.000') ?>" disabled>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Customer</td>
                            <td class="col-8 bg-light">
                                <input type="text" id="bayar_customer" class="form-control form-control-sm" disabled>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Jumlah Barang</td>
                            <td class="col-8 bg-light">
                                <div class="input-group input-group-sm">
                                    <input type="number" id="bayar_qty" class="form-control form-control-sm text-end" disabled>
                                    <span class="input-group-text">Buah</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Total Belanja</td>
                            <td class="col-8 bg-light">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp. </span>
                                    <input type="number" id="bayar_harga" class="form-control form-control-sm" disabled>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Pembayaran</td>
                            <td class="col-8 bg-light">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp. </span>
                                    <input type="number" id="bayar_uang" min="0" oninput="betulkan_nomor(this); hitung_kembalian();" class="form-control form-control-sm">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Kembali</td>
                            <td class="col-8 bg-light">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp. </span>
                                    <input type="number" id="bayar_kembalian" class="form-control form-control-sm" value="0" disabled>
                                    <span class="input-group-text" id="bayar_kembalian_icon"><i class="fa-solid fa-circle-xmark text-danger"></i></span>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark"></i> Batalkan
                    </button>
                    <button type="button" onclick="selesai();" id="btn_selesai" disabled class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-check"></i> Bayar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php include_once($site_directory . '/_layout/components/script.php'); ?>
    <script>
        $("#nama").select2({
            allowClear: true,
            placeholder: ' - Pilih customer -'
        });
    </script>
    <script>
        var all_harga = 0;
        var all_qty = 0;

        $("#btn_tambah").on("click", function() {
            $("#modalProduk").modal("show");
        });

        function pilih_produk(e) {
            var produk = JSON.parse(decodeURIComponent($(e).data('produk')));
            var id = produk.id;
            var nama = produk.nama_produk;
            var stok = produk.stok;
            var harga_satuan = produk.harga;

            tambah_row(id, nama, stok, harga_satuan);

            $("#modalProduk").modal("hide");
        }

        function tambah_row(id, nama, stok, harga_satuan) {
            var number = $("#listDetail").children().length + 1;
            var row_detail = `
                <tr id="produk-` + number + `">
                    <td class="d-none"><input type="text" value="` + id + `"></td>
                    <td><input class="form-control form-control-sm mw-50px" type="number" value="` + number + `" disabled></td>  
                    <td><input class="form-control form-control-sm" type="disabled" value="` + nama + `" disabled></td>
                    <td><input class="form-control form-control-sm mw-100px" type="number" value="0" min="0" data-max="` + stok + `" oninput="kalkulasi(); checkStok(this);"></td>
                    <td><input class="form-control form-control-sm mw-100px" type="number" value="` + harga_satuan + `" disabled></td>
                    <td><input class="form-control form-control-sm mw-100px" type="number" value="0" disabled></td>
                    <td>
                        <button type="button" title="Hapus Produk" onclick="hapus_row(` + number + `)" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $("#listDetail").append(row_detail);
        }

        function hapus_row(row) {
            $("#produk-" + row).remove();
            kalkulasi();
        }

        function checkStok(e) {
            $(e).val(parseInt($(e).val()));
            if (parseInt($(e).val()) > parseInt($(e).data("max"))) {
                alert("Sudah mencapai batas stok yang tersedia!");
                $(e).val(parseInt($(e).data("max")));
                kalkulasi();
            }
        }

        function kalkulasi() {
            all_harga = 0;
            all_qty = 0;

            $("#listDetail tr").each(function() {
                // Dapatkan jumlah qty
                var field_qty = $(this).find("td").eq(3).find("input").val();
                all_qty += parseInt(field_qty);

                // Kalkulasi dengan harga satuan
                var harga = $(this).find("td").eq(4).find("input").val();
                var sum_harga = parseInt(field_qty) * parseInt(harga);

                // Update total di row
                $(this).find("td").eq(5).find("input").val(sum_harga);
                all_harga += sum_harga;
            });

            // update total belanja
            $("#grandtotal").val("Rp " + thousandFormatter(all_harga.toString()) + ",-");
        }

        function selesaikan_transaksi() {
            if (all_qty == 0) {
                alert("Belum ada detail produk yang dibeli!");
                return;
            }

            if ($("#nama").val() == "") {
                alert("Data customer belum diisi!");
                return;
            }

            $("#bayar_all").html("Rp " + thousandFormatter(all_harga.toString()) + ",-");
            $("#bayar_nota").val($("#nonota").val());
            $("#bayar_customer").val($("#nama [value=" + $("#nama").val() + "]").text());
            $("#bayar_qty").val(all_qty);
            $("#bayar_harga").val(all_harga);
            $("#bayar_uang").val(0);
            $("#bayar_kembalian").val(0);

            $("#btn_selesai").attr("disabled", "");
            $("#bayar_kembalian_icon").html('<i class="fa-solid fa-circle-xmark text-danger"></i>');

            $("#modalBayar").modal("show");
            $('#modalBayar').on('shown.bs.modal', function() {
                $('#bayar_uang').focus()
            })
        }

        function betulkan_nomor(e) {
            if (!$(e).val())
                $(e).val(0)
            else
                $(e).val(parseInt($(e).val()));
        }

        function hitung_kembalian() {
            var x = $("#bayar_harga").val() ?? 0;
            var y = $("#bayar_uang").val() ?? 0;
            var hasil = parseInt(y) - parseInt(x);
            if (hasil < 0) {
                hasil = 0;
                $("#btn_selesai").attr("disabled", "");
                $("#bayar_kembalian_icon").html('<i class="fa-solid fa-circle-xmark text-danger"></i>');
            } else {
                $("#btn_selesai").removeAttr("disabled");
                $("#bayar_kembalian_icon").html('<i class="fa-solid fa-circle-check text-success"></i>');
            }

            $("#bayar_kembalian").val(hasil);
        }

        function selesai() {
            var x = confirm("Selesaikan transaksi?");
            if (x == true) {
                $("#btn_selesai").attr("disabled", "");
                
                // ambil data barang
                var detail = [];
                $("#listDetail tr").each(function() {
                    detail.push({
                        kode_barang: $(this).find("td").eq(0).find("input").val(),
                        qty: $(this).find("td").eq(3).find("input").val(),
                    });
                });

                // final object
                var obj = {
                    nonota: $("#bayar_nota").val(),
                    waktu: $("#bayar_waktu").val(),
                    customer: $("#nama").val(),
                    qty: $("#bayar_qty").val(),
                    total: $("#bayar_harga").val(),
                    bayar: $("#bayar_uang").val(),
                    barang: detail
                }

                // ajax
                $.ajax({
                    method: 'POST',
                    url: '<?= $site_address ?>/page/transaksi/penjualan/action_create.php',
                    data: obj
                }).done((response) => {
                    var result = JSON.parse(response);

                    if (result.status == 'S') {
                        $("#modalBayar").modal("hide");

                        toast.timer = 2000;
                        toast.willClose = () => {
                            window.location.href = '<?= $site_address ?>/page/transaksi/penjualan';
                        }

                        toastr.successHtml(result.message);
                    } else {
                        $("#modalBayar").modal("hide");
                        toastr.errorHtml(result.message);
                    }
                });
            }
        }
    </script>
</body>

</html>