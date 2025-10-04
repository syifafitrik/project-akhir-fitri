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
$current_page = 'admin';

// Main query
$q = "
    SELECT 
        id, nama, username, role, 
        created_by, created_at, 
        updated_by, updated_at
    FROM admins
    WHERE is_delete = '0'
";

// Count pagination
$statement = $db->prepare($q);
$statement->execute();
$result = $statement->get_result();
$data = $result->fetch_all(1);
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
                            <span class="card-title mb-0 fs-5 fw-semibold text-dark">List Admin</span>
                            <div class="ms-auto">
                                <button type="button" id="btn_tambah" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-plus me-1"></i>Tambah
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
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($data as $key => $user) {
                                        $no = $key + 1;
                                        $role = strtolower($user['role']) == 'admin'
                                            ? "<span class='badge badge-sm rounded-pill bg-primary'>ADMIN</span>"
                                            : "<span class='badge badge-sm rounded-pill bg-info'>USER</span>";
                                        echo "
                                            <tr>
                                                <td>" . $no . "</td>
                                                <td>" . $user['nama'] . "</td>
                                                <td>" . $user['username'] . "</td>
                                                <td>" . $role . "</td>
                                                <td>
                                                    <button class='btn btn-sm btn-primary' title='Edit' onclick='
                                                    $(`#edit_id`).val(`" . $user['id'] . "`);
                                                    $(`#edit_nama`).val(`" . $user['nama'] . "`);
                                                    $(`#edit_username`).val(`" . $user['username'] . "`);
                                                    $(`#edit_role`).val(`" . $user['role'] . "`);
                                                    $(`#modalEdit`).modal(`show`);
                                                    '><i class='fa-solid fa-pencil small'></i></button>
                                                    <button class='btn btn-sm btn-danger' title='Hapus' onclick='
                                                    $(`#hapus_id`).val(`" . $user['id'] . "`);
                                                    $(`#hapus_nama`).html(`" . $user['nama'] . "`);
                                                    $(`#hapus_username`).html(`" . $user['username'] . "`);
                                                    $(`#hapus_role`).html(`" . $user['role'] . "`);
                                                    $(`#modalHapus`).modal(`show`);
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


            <!-- Footer di sini -->
        </div>
    </div>

    <div
        class="modal fade" id="modalTambah" tabindex="-1"
        data-bs-backdrop="static" data-bs-keyboard="false"
        role="dialog" aria-labelledby="modalTambahTitle" aria-hidden="true">
        <div
            class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <form id="formTambah">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahTitle">Tambah User</h5>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tambah_nama" class="form-label">Nama</label>
                            <input type="text" name="tambah_nama" id="tambah_nama"
                                class="form-control form-control-sm" placeholder="Masukkan nama" required />
                        </div>
                        <div class="mb-3">
                            <label for="tambah_username" class="form-label">Username</label>
                            <input type="text" name="tambah_username" id="tambah_username"
                                class="form-control form-control-sm" placeholder="Masukkan username" required />
                        </div>
                        <div class="mb-3">
                            <label for="tambah_password" class="form-label">Password</label>
                            <input type="password" name="tambah_password" id="tambah_password"
                                class="form-control form-control-sm" placeholder="Masukkan password" required />
                        </div>
                        <div class="mb-3">
                            <label for="tambah_role" class="form-label">Role</label>
                            <select name="tambah_role" id="tambah_role"
                                class="form-select form-select-sm" placeholder="Pilih role" required>
                                <option value="" hidden>Silakan Pilih Role</option>
                                <option value="ADMIN">Administrator</option>
                                <option value="USER">User</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div
        class="modal fade" id="modalEdit" tabindex="-1"
        data-bs-backdrop="static" data-bs-keyboard="false"
        role="dialog" aria-labelledby="modalEditTitle" aria-hidden="true">
        <div
            class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <form id="formTambah">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditTitle">Edit User</h5>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama" class="form-label">Nama</label>
                            <input type="text" name="edit_nama" id="edit_nama"
                                class="form-control form-control-sm" placeholder="Masukkan nama" required />
                        </div>
                        <div class="mb-3">
                            <label for="edit_username" class="form-label">Username</label>
                            <input type="text" name="edit_username" id="edit_username"
                                class="form-control form-control-sm" placeholder="Masukkan username" required />
                        </div>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Password</label>
                            <input type="password" name="edit_password" id="edit_password"
                                class="form-control form-control-sm" placeholder="Kosongi jika tidak ingin mengubah" />
                        </div>
                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Role</label>
                            <select name="edit_role" id="edit_role"
                                class="form-select form-select-sm" placeholder="Pilih role" required>
                                <option value="" hidden>Silakan Pilih Role</option>
                                <option value="ADMIN">Administrator</option>
                                <option value="USER">User</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-sm btn-primary" id="btn_update">Simpan</button>
                        <input type="hidden" id="edit_id">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div
        class="modal fade" id="modalHapus" tabindex="-1"
        data-bs-backdrop="static" data-bs-keyboard="false"
        role="dialog" aria-labelledby="modalHapusTitle" aria-hidden="true">
        <div
            class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHapusTitle">Hapus Data</h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        Anda yakin ingin menghapus data user berikut?
                    </div>
                    <table class="table table-bordered table-secondary">
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Nama</td>
                            <td id="hapus_nama" class="col-8 bg-light"></td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Username</td>
                            <td id="hapus_username" class="col-8 bg-light"></td>
                        </tr>
                        <tr>
                            <td class="col-4 fw-bold bg-opacity-25">Role</td>
                            <td id="hapus_role" class="col-8 bg-light"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-sm btn-danger" id="btn_hapus">Hapus</button>
                    <input type="hidden" id="hapus_id">
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to top di sini -->
    <?php include_once($site_directory . '/_layout/components/script.php'); ?>
    <script>
        $("#btn_update").on("click", function() {
            blockUI.fire();

            var data_id = $("#edit_id").val();
            var data_nama = $("#edit_nama").val();
            var data_username = $("#edit_username").val();
            var data_password = $("#edit_password").val();
            var data_role = $("#edit_role").val();

            $.ajax({
                method: 'POST',
                url: '<?= $site_address ?>/api/setting/admin/update.php',
                data: JSON.stringify({
                    id: data_id,
                    nama: data_nama,
                    username: data_username,
                    password: data_password,
                    role: data_role,
                })
            }).done((response) => {
                var result = JSON.parse(response);

                if (result.status == 'S') {
                    blockUI.close();
                    $("#modalEdit").modal("hide");

                    toast.timer = 2000;
                    toast.willClose = () => {
                        window.location.reload();
                    }

                    toastr.successHtml(result.message);
                } else {
                    blockUI.close();
                    toastr.errorHtml(result.message);
                }
            });
        });

        $("#btn_hapus").on("click", function() {
            blockUI.fire();

            var data_id = $("#hapus_id").val();

            $.ajax({
                method: 'POST',
                url: '<?= $site_address ?>/api/setting/admin/delete.php',
                data: JSON.stringify({
                    id: data_id,
                })
            }).done((response) => {
                var result = JSON.parse(response);

                if (result.status == 'S') {
                    blockUI.close();
                    $("#modalHapus").modal("hide");

                    toast.timer = 2000;
                    toast.willClose = () => {
                        window.location.reload();
                    }

                    toastr.successHtml(result.message);
                } else {
                    blockUI.close();
                    toastr.errorHtml(result.message);
                }
            });
        });

        $("#btn_tambah").on("click", function() {
            $("#tambah_nama").val('');
            $("#tambah_username").val('');
            $("#tambah_password").val('');
            $("#tambah_role").val('');

            $("#modalTambah").modal("show");
        });

        $("#formTambah").on("submit", function(e) {
            e.preventDefault();

            blockUI.fire();

            var data_nama = $("#tambah_nama").val();
            var data_username = $("#tambah_username").val();
            var data_password = $("#tambah_password").val();
            var data_role = $("#tambah_role").val();

            $.ajax({
                method: 'POST',
                url: '<?= $site_address ?>/api/setting/admin/create.php',
                data: JSON.stringify({
                    nama: data_nama,
                    username: data_username,
                    password: data_password,
                    role: data_role,
                })
            }).done((response) => {
                var result = JSON.parse(response);

                if (result.status == 'S') {
                    blockUI.close();
                    $("#modalTambah").modal("hide");

                    toast.timer = 2000;
                    toast.willClose = () => {
                        window.location.reload();
                    }

                    toastr.successHtml(result.message);
                } else {
                    blockUI.close();
                    toastr.errorHtml(result.message);
                }
            });
        })
    </script>
</body>

</html>