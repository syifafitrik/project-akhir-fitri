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
    $result->message = "Nama pasien tidak boleh kosong!";
    $result->data = null;
}

if (($process) && empty($param->id_ruangan)) {
    $process = false;
    $result->status = "E";
    $result->message = "Ruangan tidak boleh kosong!";
    $result->data = null;
}

if (($process) && !isset($param->status)) {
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
        $input_data->id = intval($param->id);
        $input_data->nama = ucwords($param->nama);
        $input_data->alamat = ucfirst($param->alamat);
        $input_data->gender = ucwords($param->gender);
        $input_data->no_hp = strval($param->no_hp);
        $input_data->id_ruangan = intval($param->id_ruangan);
        $input_data->status = intval($param->status);
        $input_data->keterangan = ucfirst($param->keterangan);
        $input_data->user_updated = $_SESSION['user']['nama'];
        $input_data->time_updated = date('Y-m-d H:i:s');

        $q = "
            UPDATE table_pasien
            SET
                nama = ?,
                alamat = ?,
                gender = ?,
                no_hp = ?,
                id_ruangan = ?,
                status = ?,
                keterangan = ?,
                updated_by = ?,
                updated_at = ?
            WHERE id = ?
        ";
        $statement = $db->prepare($q);
        $statement->bind_param("ssssissssi", 
            $input_data->nama,
            $input_data->alamat,
            $input_data->gender,
            $input_data->no_hp,
            $input_data->id_ruangan,
            $input_data->status,
            $input_data->keterangan,
            $input_data->user_updated,
            $input_data->time_updated,
            $input_data->id
        );
        $statement->execute();
        $db_res = $statement->get_result();

        $result->status = "S";
        $result->message = "Berhasil mengubah data pasien!";
        $result->data = null;

    } catch (Exception $ex) {
        $result->status = "E";
        $result->message = "Terjadi kesalahan!";
        $result->data = $ex->getMessage();
    };
}

echo json_encode($result);
