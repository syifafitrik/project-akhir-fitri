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
        $input_data = new stdClass;
        $input_data->nama = ucwords($param->nama);
        $input_data->lokasi = ucfirst($param->lokasi);
        $input_data->status = strval($param->status);
        $input_data->keterangan = ucfirst($param->keterangan);
        $input_data->is_active = strval($param->is_active);
        $input_data->user_created = $_SESSION['user']['nama'];
        $input_data->time_created = date('Y-m-d H:i:s');

        $q = "
            INSERT INTO master_ruangan
            (nama, lokasi, status, keterangan, is_active, created_by, created_at, updated_by, updated_at)
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        $statement = $db->prepare($q);
        $statement->bind_param("ssisissss", 
            $input_data->nama,
            $input_data->lokasi,
            $input_data->status,
            $input_data->keterangan,
            $input_data->is_active,
            $input_data->user_created,
            $input_data->time_created,
            $input_data->user_created,
            $input_data->time_created
        );
        $statement->execute();
        $db_res = $statement->get_result();

        $result->status = "S";
        $result->message = "Berhasil menambahkan data ruangan!";
        $result->data = null;

    } catch (Exception $ex) {
        $result->status = "E";
        $result->message = "Terjadi kesalahan!";
        $result->data = $ex->getMessage();
    };
}

echo json_encode($result);
