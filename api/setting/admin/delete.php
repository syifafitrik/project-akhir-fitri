<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit;
}

include_once('./../../../_helper/config.php');
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: $site_address/login.php");
}

include_once($site_directory . "/_helper/database.php");

$request = file_get_contents('php://input');
$param = json_decode($request);
$result = new stdClass;

if (empty($param)) {
    $result->status = "E";
    $result->message = "Data tidak boleh kosong!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

if (empty($param->id)) {
    $result->status = "E";
    $result->message = "Data tidak ditemukan!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

// If param validation passed
try {
    // Prepare for data
    $input_data = new stdClass;
    $input_data->id = $param->id;
    $input_data->updated_at = date('Y-m-d H:i:s');
    $input_data->updated_by = $_SESSION['nama'] ?? "Sistem";

    $q = "
        UPDATE admins SET 
        is_delete = 1, updated_at = ?, updated_by = ?
        WHERE id = ?
    ";

    $statement = $db->prepare($q);
    $statement->bind_param(
        "sss",
        $input_data->updated_at,
        $input_data->updated_by,
        $input_data->id,
    );
    $statement->execute();
    $db_res = $statement->get_result();

    $result->status = "S";
    $result->message = "Berhasil menghapus data user!";
    $result->data = null;
} catch (Exception $ex) {
    $result->status = "E";
    $result->message = "Terjadi kesalahan!";
    $result->data = $ex->getMessage();
};

exit(json_encode($result, JSON_PRETTY_PRINT));
