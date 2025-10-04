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

// if (($process) && empty($param)) {
//     $process = false;
//     $result->status = "E";
//     $result->message = "Data tidak boleh kosong!";
//     $result->data = null;
// }

// If param validation passed
if ($process) {
    try {
        $q = " SELECT * FROM table_pengunjung ";

        $statement = $db->prepare($q);
        $statement->execute();
        $db_res = $statement->get_result();
        $data = $db_res->fetch_all(MYSQLI_ASSOC);

        if ($data) {
            $result->status = "S";
            $result->message = "Berhasil mendapatkan data!";
            $result->data = $data;
        } else {
            $result->status = "E";
            $result->message = "Data tidak ditemukan!";
            $result->data = [];
        }
    } catch (Exception $ex) {
        $result->status = "E";
        $result->message = "Terjadi kesalahan!";
        $result->data = $ex->getMessage();
    };
}

echo json_encode($result);
