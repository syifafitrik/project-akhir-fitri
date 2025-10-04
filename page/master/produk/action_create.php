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


if (empty($_POST['nama_produk'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Nama produk tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

if (empty($_POST['stok'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Stok tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

if (doubleval($_POST['stok']) < 0) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Stok tidak valid!'
    ];
    header("location:javascript://history.go(-1)");
}

if (empty($_POST['satuan'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Satuan tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

if (empty($_POST['harga'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Harga tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

if (empty($_POST['kategori'])) {
    $_SESSION['notification'] = [
        'icon' => 'error',
        'message' => 'Kategori tidak boleh kosong!'
    ];
    header("location:javascript://history.go(-1)");
}

// If param validation passed
try {
    // Cek kategori
    $q = " SELECT * FROM kategori WHERE id = ? ";
    $statement = $db->prepare($q);
    $statement->bind_param("i", $_POST['kategori']);
    $statement->execute();
    $result = $statement->get_result();
    $kategori = $result->fetch_array();

    // handle foto
    $foto = '';
    if (!empty($_FILES['foto'])) {
        $foto_obj = $_FILES['foto'];
        $foto = 'produk-' . strval(time()) . '.' . pathinfo($foto_obj['name'], PATHINFO_EXTENSION);

        move_uploaded_file($foto_obj['tmp_name'], $site_directory . '\\assets\\uploads\\produk\\' . $foto);
    }

    // query insert
    $q = "
        INSERT INTO produk (nama_produk, stok, foto, satuan, harga, id_kategori, kategori, is_aktif, created_at, created_by, updated_at, updated_by)
        VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?, ?)
    ";

    $statement = $db->prepare($q);
    $statement->bind_param(
        "sissiisssss",
        $_POST['nama_produk'],
        $_POST['stok'],
        $foto,
        $_POST['satuan'],
        $_POST['harga'],
        $kategori['id'],
        $kategori['nama_kategori'],
        date('Y-m-d H:i:s.000'),
        $_SESSION['user']['nama'],
        date('Y-m-d H:i:s.000'),
        $_SESSION['user']['nama']
    );
    $statement->execute();
    // $db_res = $statement->get_result();

    $_SESSION['notification'] = [
        'icon' => 'success',
        'message' => 'Berhasil menambah data!'
    ];
    header("location: $site_address/page/master/produk/index.php");
} catch (Exception $ex) {
    $_SESSION['notification'] = [
        'icon' => 'success',
        'message' => 'Terjadi kesalahan! Error: ' . $ex->getMessage()
    ];
    header("location:javascript://history.go(-1)");
};
exit;
