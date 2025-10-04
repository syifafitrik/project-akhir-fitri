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
    $result->message = "Nama pasien tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->gender)) {
    $process = false;
    $result->status = "E";
    $result->message = "Gender pasien tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->id_ruangan)) {
    $process = false;
    $result->status = "E";
    $result->message = "Ruangan tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->status)) {
    $process = false;
    $result->status = "E";
    $result->message = "Status pasien tidak boleh kosong!";
    $result->data = null;
}

// If param validation passed
if ($process) {
    try {
        // Prepare for data
        $input_data = new stdClass;
        $input_data->nama = ucwords($param->nama);
        $input_data->alamat = ucfirst($param->alamat);
        $input_data->gender = ucwords($param->gender);
        $input_data->no_hp = strval($param->no_hp);
        $input_data->id_ruangan = intval($param->id_ruangan);
        $input_data->status = intval($param->status);
        $input_data->keterangan = ucfirst($param->keterangan);
        $input_data->waktu_masuk = strval($param->waktu_masuk);
        $input_data->waktu_keluar = strval($param->waktu_keluar);
        $input_data->user_created = $_SESSION['user']['nama'];
        $input_data->time_created = date('Y-m-d H:i:s');

        $q = "
            INSERT INTO table_pasien
            (nama, alamat, gender, no_hp, id_ruangan, status, keterangan, waktu_masuk, waktu_keluar, created_by, created_at, updated_by, updated_at)
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        $statement = $db->prepare($q);
        $statement->bind_param("ssssissssssss", 
            $input_data->nama,
            $input_data->alamat,
            $input_data->gender,
            $input_data->no_hp,
            $input_data->id_ruangan,
            $input_data->status,
            $input_data->keterangan,
            $input_data->waktu_masuk,
            $input_data->waktu_keluar,
            $input_data->user_created,
            $input_data->time_created,
            $input_data->user_created,
            $input_data->time_created,
        );
        $statement->execute();
        $db_res = $statement->get_result();

        $result->status = "S";
        $result->message = "Berhasil menambahkan data pasien!";
        $result->data = null;

    } catch (Exception $ex) {
        $result->status = "E";
        $result->message = "Terjadi kesalahan!";
        $result->data = $ex->getMessage();
    };
}

echo json_encode($result);
