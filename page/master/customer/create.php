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
$current_page = 'customer';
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
                <form action="<?= $site_address ?>/page/master/customer/action_create.php" method="POST">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex flex-row align-items-center">
                                <span class="card-title mb-0 fs-5 fw-semibold text-dark">Tambah Data Customer</span>
                                <div class="ms-auto">
                                    <a type="button" title="Kembali" href="<?= $site_address ?>/page/master/customer/index.php" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-xmark me-1"></i>Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama<span class="text-danger">*</span></label>
                                    <input
                                        class="form-control form-control-sm"
                                        type="text" name="nama" id="nama"
                                        placeholder="Masukkan nama customer"
                                        required />
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat<span class="text-danger">*</span></label>
                                    <textarea
                                        class="form-control form-control-sm"
                                        type="text" name="alamat" id="alamat"
                                        placeholder="Masukkan alamat customer"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" title="Simpan" class="btn btn-success btn-sm">
                                        <i class="fa-solid fa-save me-1"></i>Simpan
                                    </button>
                                    <button type="reset" title="Reset" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-refresh me-1"></i>Ulangi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scroll to top di sini -->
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