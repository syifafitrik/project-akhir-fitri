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

// Main query
$q = "
    SELECT *
    FROM `order`
    ORDER BY id DESC
    LIMIT 25
";

// Count pagination
$statement = $db->prepare($q);
$statement->execute();
$result = $statement->get_result();
$data = $result->fetch_all(1); // 1 => MYSQLI_ASSOC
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
                            <span class="card-title mb-0 fs-5 fw-semibold text-dark">Riwayat Penjualan Terakhir</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover small">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nota</th>
                                        <th>Tanggal</th>
                                        <th>Nama Customer</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($data as $key => $data) {
                                        $no = $key + 1;

                                        echo "
                                            <tr>
                                                <td>" . $no . "</td>
                                                <td>" . $data['nonota'] . "</td>
                                                <td>" . $data['tgl'] . "</td>
                                                <td>" . $data['nama_customer'] . "</td>
                                                <td>" . $data['total'] . "</td>
                                                <td>
                                                    <a title='Lihat Detail' class='btn btn-sm btn-primary' 
                                                        href='$site_address/page/rekap/penjualan/detail.php?nota=" . $data['nonota'] . "'>
                                                        <i class='fa-solid fa-eye'></i>
                                                    </a>
                                                </td>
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
    <script>
        <?php if (isset($_SESSION['notification'])) { ?>
            $(document).ready(() => {
                Swal.fire({
                    icon: '<?= $_SESSION['notification']['icon'] ?? '' ?>',
                    title: 'Perhatian!',
                    text: '<?= $_SESSION['notification']['message'] ?? '' ?>',
                });
                <?php
                unset($_SESSION['notification']);
                session_commit();
                ?>
            });
        <?php } ?>
    </script>
</body>

</html>