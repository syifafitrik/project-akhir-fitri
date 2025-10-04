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

// Get data
if ($_REQUEST['id'] && intval($_REQUEST['id']) > 0) {
    $q = "
        SELECT *
        FROM produk
        WHERE id = ?
    ";

    $statement = $db->prepare($q);
    $statement->bind_param("s", $_REQUEST['id']);
    $statement->execute();
    $db_res = $statement->get_result();
    $data = $db_res->fetch_object();

    if ($data == null) {
        $_SESSION['notification'] = [
            'icon' => 'error',
            'message' => 'Data produk tidak ditemukan!'
        ];
        session_commit();
        header("Location: $site_address/page/master/produk/index.php");
    }
} else {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Data produk tidak ditemukan!'
    ];
    session_commit();
    header("Location: $site_address/page/master/produk/index.php");
}

// Kategori
$q = "
    SELECT *
    FROM kategori
";

$statement = $db->prepare($q);
$statement->execute();
$db_res = $statement->get_result();
$kategori = $db_res->fetch_all(1); // 1 => MYSQLI_ASSOC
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
                <form action="<?= $site_address ?>/page/master/produk/action_edit.php" method="POST" enctype="multipart/form-data">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex flex-row align-items-center">
                                <span class="card-title mb-0 fs-5 fw-semibold text-dark">Tambah Data Produk</span>
                                <div class="ms-auto">
                                    <a type="button" title="Kembali" href="<?= $site_address ?>/page/master/produk/index.php" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-xmark me-1"></i>Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-row gap-2">
                                <div class="col-6">
                                    <input type="hidden" name="id" value="<?= $data->id ?>">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Produk<span class="text-danger">*</span></label>
                                        <input
                                            class="form-control form-control-sm"
                                            type="text" name="nama_produk" id="nama_produk"
                                            placeholder="Masukkan nama produk"
                                            value="<?= $data->nama_produk ?>"
                                            required />
                                    </div>
                                    <div class="mb-3">
                                        <label for="stok" class="form-label">Stok Produk<span class="text-danger">*</span></label>
                                        <input
                                            class="form-control form-control-sm"
                                            type="number" name="stok" id="stok"
                                            placeholder="Masukkan stok produk"
                                            value="<?= $data->stok ?>"
                                            required />
                                    </div>
                                    <div class="mb-3">
                                        <label for="satuan" class="form-label">Satuan<span class="text-danger">*</span></label>
                                        <input
                                            class="form-control form-control-sm"
                                            type="text" name="satuan" id="satuan"
                                            placeholder="Masukkan satuan produk"
                                            value="<?= $data->satuan ?>"
                                            required />
                                    </div>
                                    <div class="mb-3">
                                        <label for="harga" class="form-label">Harga<span class="text-danger">*</span></label>
                                        <input
                                            class="form-control form-control-sm"
                                            type="number" name="harga" id="harga"
                                            placeholder="Masukkan harga produk"
                                            value="<?= $data->harga ?>"
                                            required />
                                    </div>
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">Kategori<span class="text-danger">*</span></label>
                                        <select
                                            class="form-select form-select-sm"
                                            name="kategori" id="kategori" required>
                                            <option value="" hidden <?= empty($data->id_kategori) ? 'selected' : '' ?>>- Pilih Kategori -</option>
                                            <?php
                                            foreach ($kategori as $x) {
                                                if ($x['id'] == $data->id_kategori)
                                                    echo "<option selected value='" . $x['id'] . "'>" . $x['nama_kategori'] . "</option>";
                                                else
                                                    echo "<option value='" . $x['id'] . "'>" . $x['nama_kategori'] . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="foto" class="form-label">Foto Produk</label>
                                        <input
                                            class="form-control form-control-sm"
                                            type="file" name="foto" id="foto"
                                            placeholder="Pilih foto mengganti foto produk"
                                            accept="image/*" />
                                        <small class="form-text text-muted">> Silakan upload untuk mengubah gambar</small>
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
                                <div class="col d-flex flex-column gap-2 text-center">
                                    <div class="h-auto w-auto mx-auto p-2 border rounded text-center shadow">
                                        <?php
                                        if ($data->foto == null || $data->foto == '')
                                            $foto = $site_address . "/assets/media/misc/image.png";
                                        else
                                            $foto = $site_address . '/assets/uploads/produk/' . $data->foto;
                                        ?>

                                        <img
                                            src="<?= $foto ?>"
                                            alt="Foto Produk" class="img-fluid object-fit-cover mh-200px mw-200px">
                                    </div>
                                    <span>Foto Produk</span>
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