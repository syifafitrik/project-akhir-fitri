<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit;
}

include_once('./../../../_helper/config.php');
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: $site_address/login.php");
}

include_once("./../../../_helper/database.php");

$request = file_get_contents('php://input');
$param = json_decode($request);
$process = true;
$result = new stdClass;

if (($process) && empty($param)) {
    $process = false;
    $result->status = "E";
    $result->message = "Data tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->id)) {
    $process = false;
    $result->status = "E";
    $result->message = "Data tidak ditemukan!";
    $result->data = null;
}

// If param validation passed
if ($process) {
    try {
        // Cek username sudah dipakai atau belum
        $q = "
            SELECT
                id
            FROM table_pengunjung 
            WHERE id = ?
        ";

        $statement = $db->prepare($q);
        $statement->bind_param("i", $param->id);
        $statement->execute();
        $db_res = $statement->get_result();
        $data = $db_res->fetch_object();
        
        if (!isset($data)) {
            $result->status = "E";
            $result->message = "Data tidak ditemukan!";
            $result->data = null;
        } else {
            // Prepare for data
            $model = new stdClass;
            $model->id = intval($param->id);
            $model->is_delete = 1;
            $model->user_updated = $_SESSION['user']['nama'];
            $model->time_updated = date('Y-m-d H:i:s');

            $q = "
                DELETE FROM table_pengunjung
                WHERE id = ?
            ";
            $statement = $db->prepare($q);
            $statement->bind_param(
                "i", $model->id
            );
            $statement->execute();
            $db_res = $statement->get_result();

            $result->status = "S";
            $result->message = "Berhasil menghapus data pengunjung!";
            $result->data = null;
        }
    } catch (Exception $ex) {
        $result->status = "E";
        $result->message = "Terjadi kesalahan!";
        $result->data = $ex->getMessage();
    };
}

echo json_encode($result);
