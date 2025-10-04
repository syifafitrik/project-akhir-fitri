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

if (($process) && empty($param->nama)) {
    $process = false;
    $result->status = "E";
    $result->message = "Nama ruangan tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->lokasi)) {
    $process = false;
    $result->status = "E";
    $result->message = "Lokasi tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->status)) {
    $process = false;
    $result->status = "E";
    $result->message = "Status ketersediaan tidak boleh kosong!";
    $result->data = null;
}

// If param validation passed
if ($process) {
    try {
        // Prepare for data
        $model = new stdClass;
        $model->id = intval($param->id);
        $model->nama = ucwords($param->nama);
        $model->lokasi = ucfirst($param->lokasi);
        $model->status = strval($param->status);
        $model->keterangan = ucfirst($param->keterangan);
        $model->is_active = strval($param->is_active);
        $model->user_updated = $_SESSION['user']['nama'];
        $model->time_updated = date('Y-m-d H:i:s');

        $q = "
            UPDATE master_ruangan
            SET
                nama = ?,
                lokasi = ?,
                status = ?,
                keterangan = ?,
                is_active = ?,
                updated_by = ?,
                updated_at = ?
            WHERE id = ?
        ";
        $statement = $db->prepare($q);
        $statement->bind_param(
            "ssisissi",
            $model->nama,
            $model->lokasi,
            $model->status,
            $model->keterangan,
            $model->is_active,
            $model->user_updated,
            $model->time_updated,
            $model->id
        );
        $statement->execute();
        $db_res = $statement->get_result();

        $result->status = "S";
        $result->message = "Berhasil mengubah data ruangan!";
        $result->data = null;
    } catch (Exception $ex) {
        $result->status = "E";
        $result->message = "Terjadi kesalahan!";
        $result->data = $ex->getMessage();
    };
}

echo json_encode($result);
