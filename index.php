<?php
// Check login / belum login
include_once('./_helper/config.php');
include_once($site_directory . '/_helper/database.php');

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: $site_address/login.php");
}

// Init page
include_once('./_layout/components/head.php');

// Main query
$q = $db->query("
    SELECT COALESCE(SUM(a.qty), 0) hasil
    FROM order_detail a
    WHERE tgl = CURDATE()
");
$penjualan_harian = $q->fetch_array()['hasil'];

$q = $db->query("
    SELECT COALESCE(SUM(a.qty), 0) hasil 
    FROM order_detail a 
    WHERE tgl
    BETWEEN DATE_ADD(CURDATE(), interval -WEEKDAY(CURDATE()) -1 day) 
    AND DATE_ADD(DATE_ADD(CURDATE(), INTERVAL -WEEKDAY(CURDATE()) -1 DAY), INTERVAL 6 DAY) - INTERVAL 1 DAY
");
$penjualan_mingguan = $q->fetch_array()['hasil'];

$q = $db->query("
    SELECT COALESCE(SUM(a.qty), 0) hasil
    FROM order_detail a
    WHERE tgl
    BETWEEN CAST(DATE_FORMAT(CURDATE(), '%Y-%m-01') AS DATE) 
    AND LAST_DAY(CURDATE())
");
$penjualan_bulanan = $q->fetch_array()['hasil'];

?>

<body class="sb-nav-fixed">
    <?php include_once('./_layout/components/sidebar_fix.php'); ?>
    <?php include_once('./_layout/components/navbar.php'); ?>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark show" id="sidenavAccordion">
                <div class="px-3 bg-success">
                    <?php include_once('./_layout/components/user_menu.php'); ?>
                </div>
                <?php include_once('./_layout/components/sidebar.php'); ?>
            </nav>
        </div>
        <div class="offcanvas-backdrop sidebar-backdrop fade" id="sidebarBackdrop"></div>
        <div id="layoutSidenav_content" class="justify-content-start">
            <div class="d-flex flex-row flex-wrap p-3">
                <div class="col-4 p-2">
                    <div class="card bg-opacity-75 shadow" style="background-color:palevioletred;">
                        <div class="card-body d-flex" style="height: 300px;">
                            <span class="m-auto fw-bold text-white" style="font-size: 100px;"><?= $penjualan_harian ?></span>
                        </div>
                        <div class="card-footer text-center text-white">
                            <h3>Produk Terjual Hari Ini</h3>
                        </div>
                    </div>
                </div>
                <div class="col-4 p-2">
                    <div class="card bg-opacity-75 shadow" style="background-color: steelblue;">
                        <div class="card-body d-flex" style="height: 300px;">
                            <span class="m-auto fw-bold text-white" style="font-size: 100px;"><?= $penjualan_mingguan ?></span>
                        </div>
                        <div class="card-footer text-center text-white">
                            <h3>Produk Terjual Minggu Ini</h3>
                        </div>
                    </div>
                </div>
                <div class="col-4 p-2">
                    <div class="card bg-opacity-75 shadow" style="background-color: cornflowerblue;">
                        <div class="card-body d-flex" style="height: 300px;">
                            <span class="m-auto fw-bold text-white" style="font-size: 100px;"><?= $penjualan_bulanan ?></span>
                        </div>
                        <div class="card-footer text-center text-white">
                            <h3>Produk Terjual Bulan Ini</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once('./_layout/components/script.php'); ?>
</body>

</html>