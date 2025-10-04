<?php

$page_title = "Data Inventory";

include_once('./../../_helper/config.php');
include_once('./../../_helper/database.php');

$id = $_GET['id'];


$sql = "SELECT * FROM ms_barang WHERE id = ?";
$statement = $conn->prepare($sql);
$statement->bind_param("i", $id);
$statement->execute();
$data_barang = $statement->get_result()->fetch_assoc();

if (!$data_barang){
    header("Location: $site_address");
    exit;
}

?>

<?php include_once('./../../_layout/components/head.php'); ?>

<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">

    <?php include_once('./../../_layout/components/init_theme.php'); ?>

    <div class="d-flex flex-column flex-root app-root bg-gray-200" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid " id="kt_app_page">
            <?php include_once('./../../_layout/components/navbar.php'); ?>

            <div class="app-wrapper flex-column flex-row-fluid " id="kt_app_wrapper">
                <?php include_once('./../../_layout/components/sidebar.php'); ?>

                <div class="app-main flex-column flex-row-fluid " id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                                    <h1
                                        class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                                        <?= $page_title ?>
                                    </h1>
                                </div>
                            </div>
                        </div>
                        <div id="kt_app_content" class="app-content  flex-column-fluid ">
                            <div id="kt_app_content_container" class="app-container  container-fluid ">

                                <!-- ISI -->


                                <form id="form-create">
                                    <input type="hidden" id="id" value="<?= $data_barang['id']; ?>">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Form <?= $page_title ?>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="nama" class="form-label">Nama</label>
                                                    <input type="text" name="nama" id="nama" class="form-control"
                                                        placeholder="Masukkan nama barang" value="<?= $data_barang['nama']; ?>"/>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="nama_jenis" class="form-label">Nama Jenis</label>
                                                    <input type="text" name="nama_jenis" id="nama_jenis"
                                                        class="form-control" placeholder="Masukkan jenis barang" value="<?= $data_barang['nama_jenis']; ?>"/>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <textarea name="keterangan" id="keterangan"
                                                        placeholder="Masukkan keterangan"
                                                        class="form-control"><?= $data_barang['keterangan']; ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="jumlah" class="form-label">Jumlah</label>
                                                    <input type="number" name="jumlah" id="jumlah" class="form-control"
                                                        placeholder="Masukkan jumlah barang" value="<?= $data_barang['jumlah']; ?>" />
                                                </div>

                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <button type="button" id="btnSubmit" class="btn btn-sm btn-primary">
                                                Simpan
                                            </button>
                                            <button type="button" id="btnCancel" class="btn btn-sm btn-secondary">
                                                Batalkan
                                            </button>
                                        </div>

                                    </div>
                                </form>



                                <!-- ISI -->


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once('./../../_layout/components/scroll_top.php'); ?>
    <?php include_once('./../../_layout/components/script.php'); ?>
    <script>
        function goRedirect(){
            window.location.href = "<?= $site_address ?>/page/inventory/";
        }

        $("#btnCancel").on("click", function (e) {
            e.preventDefault();
            goRedirect();
        });

        $("#btnSubmit").on("click", function (e) {
            e.preventDefault();

            let formData = new Object;
            formData.id = $("#id").val();
            formData.nama = $("#nama").val();
            formData.nama_jenis = $("#nama_jenis").val();
            formData.keterangan = $("#keterangan").val();
            formData.jumlah = $("#jumlah").val();

            $.ajax({
                url: "<?= $site_address ?>/api/barang/update-barang.php",
                type: "POST",
                dataType: "JSON",
                data: JSON.stringify(formData),
                contentType: false,
                processData: false,
                success: function (res) {
                    console.log(res);
                    if (res.status == 'S') {
                        Swal.fire({
                            icon: 'success',
                            title: res.message,
                            showConfirmButton: false,
                            timer: 1500,
                            willClose: goRedirect
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: res.message,
                        });
                    }
                },
                error: function (request, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: error,
                    });
                }
            });
        });
    </script>
</body>

</html>