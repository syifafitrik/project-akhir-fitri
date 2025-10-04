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
$current_page = 'penjualan';

// Get data
if ($_REQUEST['nota'] && $_REQUEST['nota'] != '') {
    $q = "
        SELECT *
        FROM `order`
        WHERE nonota = ?
    ";

    $statement = $db->prepare($q);
    $statement->bind_param("s", $_REQUEST['nota']);
    $statement->execute();
    $db_res = $statement->get_result();
    $order = $db_res->fetch_object(); // msqli_assoc

    if (empty($order)) {
        $_SESSION['notification'] = [
            'icon' => 'error',
            'message' => 'Data penjualan tidak ditemukan!'
        ];
        session_commit();
        header("Location: $site_address/page/rekap/penjualan/index.php");
    }
    
    $q = "
        SELECT *
        FROM order_detail
        WHERE nonota = ?
    ";

    $statement = $db->prepare($q);
    $statement->bind_param("s", $_REQUEST['nota']);
    $statement->execute();
    $db_res = $statement->get_result();
    $data = $db_res->fetch_all(1); // msqli_assoc

    if (empty($data)) {
        $_SESSION['notification'] = [
            'icon' => 'error',
            'message' => 'Data penjualan tidak ditemukan!'
        ];
        session_commit();
        header("Location: $site_address/page/rekap/penjualan/index.php");
    }
} else {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Data penjualan tidak ditemukan!'
    ];
    session_commit();
    header("Location: $site_address/page/rekap/penjualan/index.php");
}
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
                            <span class="card-title mb-0 fs-5 fw-semibold text-dark">Detail Penjualan</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-secondary table-sm">
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Nota</td>
                                <td class="col-8 bg-light">
                                    <input type="text" value="<?= $order->nonota ?>" class="form-control form-control-sm" disabled>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Waktu Transaksi</td>
                                <td class="col-8 bg-light">
                                    <input type="text" value="<?= $order->created_at ?>" class="form-control form-control-sm" disabled>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Customer</td>
                                <td class="col-8 bg-light">
                                    <input type="text" value="<?= $order->nama_customer ?>" class="form-control form-control-sm" disabled>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Jumlah Barang</td>
                                <td class="col-8 bg-light">
                                    <div class="input-group input-group-sm">
                                        <input type="number" value="<?= $order->total_qty ?>" class="form-control form-control-sm text-end" disabled>
                                        <span class="input-group-text">Buah</span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Total Belanja</td>
                                <td class="col-8 bg-light">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp. </span>
                                        <input type="number" value="<?= $order->total ?>" class="form-control form-control-sm" disabled>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Pembayaran</td>
                                <td class="col-8 bg-light">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp. </span>
                                        <input type="number" value="<?= $order->bayar ?>" class="form-control form-control-sm" disabled>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold bg-opacity-25">Kembali</td>
                                <td class="col-8 bg-light">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp. </span>
                                        <input type="number" value="<?= ($order->bayar - $order->total) ?>" class="form-control form-control-sm" disabled>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover small">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Produk</th>
                                        <th>Qty</th>
                                        <th>Harga Satuan</th>
                                        <th>Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($data as $key => $data) {
                                        $no = $key + 1;

                                        echo "
                                            <tr>
                                                <td>" . $no . "</td>
                                                <td>" . $data['nama_produk'] . "</td>
                                                <td>" . $data['qty'] . "</td>
                                                <td>" . $data['harga_satuan'] . "</td>
                                                <td>" . $data['total_harga'] . "</td>
                                            </tr>
                                        ";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once($site_directory . '/_layout/components/script.php'); ?>
</body>

</html>