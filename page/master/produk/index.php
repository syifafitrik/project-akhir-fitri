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
$current_page = 'produk';

// Main query
$q = "
    SELECT a.*, b.nama_kategori
    FROM produk a
    LEFT JOIN kategori b ON a.id_kategori = b.id
    ORDER BY updated_at DESC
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
                            <span class="card-title mb-0 fs-5 fw-semibold text-dark">List Produk</span>
                            <div class="ms-auto">
                                <a type="button" href="<?= $site_address ?>/page/master/produk/create" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-plus me-1"></i>Tambah
                                </a>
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
                                        <th>Foto Produk</th>
                                        <th>Stok</th>
                                        <th>Satuan</th>
                                        <th>Harga</th>
                                        <th>Kategori</th>
                                        <th>Diperbaharui</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($data as $key => $data) {
                                        $no = $key + 1;

                                        $foto = "";
                                        if ($data['foto'] == null || $data['foto'] == '')
                                            $foto = $site_address . "/assets/media/misc/image.png";
                                        else
                                            $foto = $site_address . '/assets/uploads/produk/' . $data['foto'];

                                        echo "
                                            <tr>
                                                <td>" . $no . "</td>
                                                <td>" . $data['nama_produk'] . "</td>
                                                <td><img src='" . $foto . "' alt='Foto Produk' class='mh-100px mw-100px object-fit-cover img-fluid'></td>
                                                <td>" . $data['stok'] . "</td>
                                                <td>" . $data['satuan'] . "</td>
                                                <td>" . $data['harga'] . "</td>
                                                <td>" . $data['nama_kategori'] . "</td>
                                                <td>" . ($data['updated_at'] ?? '-') . "</td>
                                                <td>
                                                    <a class='btn btn-sm btn-primary' title='Edit' href='$site_address/page/master/produk/edit?id=" . $data['id'] . "'>
                                                        <i class='fa-solid fa-pencil small'></i>
                                                    </a>
                                                    <button class='btn btn-sm btn-danger' title='Hapus' onclick='
                                                    $(`#hapus_id`).val(`" . $data['id'] . "`);
                                                    $(this).attr(`disabled`, 1);
                                                    hapus();
                                                    '><i class='fa-solid fa-trash small'></i></button>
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
    <input type="hidden" id="hapus_id">

    <?php include_once($site_directory . '/_layout/components/script.php'); ?>
    <script>
        function hapus() {
            var data_id = $("#hapus_id").val();

            $.ajax({
                method: 'POST',
                url: '<?= $site_address ?>/page/master/produk/action_delete.php',
                data: JSON.stringify({
                    id: data_id,
                })
            }).done((response) => {
                var result = JSON.parse(response);

                if (result.status == 'S') {
                    toast.timer = 2000;
                    toast.willClose = () => {
                        window.location.reload();
                    }

                    toastr.successHtml(result.message);
                } else {
                    toastr.errorHtml(result.message);
                }
            });
        }
    </script>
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