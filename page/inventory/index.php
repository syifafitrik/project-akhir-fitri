<?php

$page_title = "Data Inventory";

include_once('./../../_helper/database.php');

$sql = "SELECT * FROM ms_barang";
$data_barang = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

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


                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title">
                                            Tabel <?= $page_title ?>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <a id="btnTambah" class="btn btn-sm btn-primary" href="./create.php"
                                                role="button">
                                                <i class="fa-solid fa-add"></i>
                                                Tambah Data
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-rounded d-table"
                                                id="table-index">
                                                <thead>
                                                    <tr class="bg-dark">
                                                        <th scope="col" class="text-white">Action</th>
                                                        <th scope="col" class="text-white">No.</th>
                                                        <th scope="col" class="text-white">Nama Barang</th>
                                                        <th scope="col" class="text-white">Jenis Barang</th>
                                                        <th scope="col" class="text-white">Jumlah</th>
                                                        <th scope="col" class="text-white">Keterangan</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>



                                <!-- ISI -->


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-delete" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        role="dialog">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-gray-200">
                    <h3 class="modal-title">
                        <i class="icon fa-solid fa-exclamation-triangle text-danger fs-3"></i>
                        Hapus data
                    </h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="fs-6">
                        Anda yakin ingin menghapus data barang berikut?
                    </div>
                    <table class="table shadow-sm table-bordered my-3 shadow-sm">
                        <tbody>
                            <tr>
                                <td class="col-4 fw-bold">Nama Barang</td>
                                <td class="col-8" id="modal-delete-nama"></td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold">Jenis Barang</td>
                                <td class="col-8" id="modal-delete-nama_jenis"></td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold">Keterangan</td>
                                <td class="col-8" id="modal-delete-keterangan"></td>
                            </tr>
                            <tr>
                                <td class="col-4 fw-bold">Jumlah</td>
                                <td class="col-8" id="modal-delete-jumlah"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-gray-200">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                        Batalkan
                    </button>
                    <button id="modal-delete-confirm" type="button" class="btn btn-sm btn-danger">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="modal-delete-id">


    <?php include_once('./../../_layout/components/scroll_top.php'); ?>
    <?php include_once('./../../_layout/components/script.php'); ?>
    <script>
        function goRedirect() {
            window.location.href = "<?= $site_address ?>/page/inventory/";
        }

        var dataTable = $('#table-index')
            .on("draw.dt", function (e, dt, type, indexes) {
                let id = e.target.attributes.id.nodeValue;
                $('#' + id + '_processing').addClass('d-none');
                $('#' + id + '_filter').addClass('d-flex flex-row align-items-center justify-content-md-end justify-content-center px-0 pt-md-4 pb-md-3 py-3');
                $('#' + id + '_filter label').addClass('me-2');
                $('#' + id + '_filter [type=search]').addClass('w-auto');
                $('#' + id + '_filter [type=search]').appendTo('#' + id + '_filter');
                $('#' + id + '_length').addClass('d-flex flex-row align-items-center justify-content-md-start justify-content-center px-0 pt-md-4 pb-md-3 py-3');
                $('#' + id + '_length [name=' + id + '_length]').addClass('mx-2');
                $('#' + id + '_info').parent().addClass('d-flex align-items-center justify-content-md-start justify-content-center py-3');
                $('#' + id + '_paginate ul.pagination').addClass('justify-content-md-end justify-content-center py-3');
            })
            .DataTable({
                responsive: true,
                processing: true,
                searching: true,
                columns: [
                    {
                        data: 'id',
                        name: 'id',
                        searchable: false,
                        orderable: false,
                        defaultContent: '-',
                        render: function (data, type, row) {
                            let btn = `
                                <a href="<?= $site_address ?>/page/inventory/edit.php?id=`+ data + `" type="button" class="btn btn-icon btn-sm btn-primary">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>
                                <button onclick='showModalDelete(`+ JSON.stringify(row) + `)' type="button" class="btn btn-icon btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            `;
                            return btn;
                        }
                    },
                    {
                        data: 'id',
                        name: 'id',
                        searchable: false,
                        orderable: false,
                        defaultContent: '-',
                        render: function (data, type, full, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'nama',
                        name: 'nama',
                        defaultContent: "-",
                    },
                    {
                        data: 'nama_jenis',
                        name: 'nama_jenis',
                        defaultContent: "-",
                    },
                    {
                        data: 'jumlah',
                        name: 'jumlah',
                        defaultContent: "-",
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan',
                        defaultContent: "-",
                    },
                ],
                data: <?= json_encode($data_barang); ?>,
            });

        var modal_delete = new bootstrap.Modal(document.getElementById('modal-delete'));
        function showModalDelete(data) {
            $('#modal-delete-id').val(data.id);
            $('#modal-delete-nama').html(data.nama);
            $('#modal-delete-nama_jenis').html(data.nama_jenis);
            $('#modal-delete-keterangan').html(data.keterangan);
            $('#modal-delete-jumlah').html(data.jumlah);
            $('#modal-delete-confirm').attr('onclick', 'goDelete()');
            modal_delete.show();
        }

        function goDelete() {
            let x = new Object();
            x.id = $('#modal-delete-id').val();

            $.ajax({
                method: 'POST',
                url: '<?= $site_address; ?>/api/barang/delete-barang.php',
                data: JSON.stringify(x),
                dataType: 'JSON',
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
        }
    </script>
</body>

</html>