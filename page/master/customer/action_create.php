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


if (empty($_POST['nama'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Nama tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

if (empty($_POST['alamat'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Alamat tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

// If param validation passed
try {
    $q = "
        INSERT INTO customers (nama, alamat, total_order)
        VALUES (?, ?, 0)
    ";

    $statement = $db->prepare($q);
    $statement->bind_param(
        "ss",
        $_POST['nama'],
        $_POST['alamat']
    );
    $statement->execute();
    // $db_res = $statement->get_result();

    $_SESSION['notification'] = [
        'icon' => 'success',
        'message' => 'Berhasil menambah data!'
    ];
    header("location: $site_address/page/master/customer/index.php");
} catch (Exception $ex) {
    $_SESSION['notification'] = [
        'icon' => 'success',
        'message' => 'Terjadi kesalahan! Error: '. $ex->getMessage()
    ];
    header("location:javascript://history.go(-1)");
};
exit;