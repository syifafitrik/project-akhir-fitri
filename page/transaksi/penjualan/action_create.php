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

$result = new stdClass;

if (empty($_POST['nonota'])) {
    $result->status = "E";
    $result->message = "Nomor nota tidak valid!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

if (empty($_POST['customer'])) {
    $result->status = "E";
    $result->message = "Data customer tidak ditemukan!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

if (empty($_POST['barang'])) {
    $result->status = "E";
    $result->message = "Data detail pembelian tidak valid!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

try {
    $today = date('Y-m-d');
    $timestamp = $_POST["waktu"];

    // cek customer
    $statement = $db->prepare("
        SELECT * FROM customers
        WHERE customer_id = ?
    ");

    $statement->bind_param("i", $_POST['customer']);
    $statement->execute();
    $customer = $statement->get_result()->fetch_object();

    if ($customer == null) {
        $result->status = "E";
        $result->message = "Data customer tidak ditemukan!";
        $result->data = null;
        exit(json_encode($result, JSON_PRETTY_PRINT));
    }

    // barang
    $produk = [];
    $q = $db->query("
        SELECT * FROM produk
    ");
    $produk = $q->fetch_all(1);
    $id_produk = array_column($produk, "id", null);
    // exit(json_encode($id_produk));

    // cek barangnya valid atau nggak
    $temp_produk = [];
    foreach ($_POST['barang'] as $key => $barang) {
        if (!in_array($barang['kode_barang'], $id_produk)) {
            $result->status = "E";
            $result->message = "Data produk dengan id (" . $barang['kode_barang'] . ") tidak ditemukan!";
            $result->data = null;
            exit(json_encode($result, JSON_PRETTY_PRINT));
        }

        $current_produk = current(array_filter($produk, function ($e) use ($barang) {
            return $e['id'] == $barang['kode_barang'];
        }));

        // insert ke order_detail
        $statement = $db->prepare("
            INSERT INTO order_detail (nonota, tgl, id_produk, nama_produk, qty, harga_satuan, total_harga, created_at, created_by, updated_at, updated_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $harga = $current_produk['harga'] * $barang['qty'];
        $statement->bind_param(
            "ssisiiissss",
            $_POST['nonota'], // nonota
            $today, // tgl
            $current_produk['id'], // id_produk
            $current_produk['nama_produk'], // nama_produk
            $barang['qty'], // qty
            $current_produk['harga'], // harga_satuan
            $harga, // total_harga
            $timestamp, // created_at
            $_SESSION['user']['nama'], // created_by
            $timestamp, // updated_at
            $_SESSION['user']['nama'] // updated_by
        );
        $statement->execute();

        // update stok produk
        $statement = $db->prepare("
            UPDATE produk
            SET stok = ?
            WHERE id = ?
        ");

        $update_stok = intval($current_produk['stok']) - intval($barang['qty']);
        $statement->bind_param(
            "si",
            $update_stok, // qty
            $current_produk['id']
        );
        $statement->execute();
    }

    // tambah ke order
    $statement = $db->prepare("
        INSERT INTO `order` (nonota, tgl, id_customer, nama_customer, total_qty, total, bayar, is_completed, created_at, created_by, updated_at, updated_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?)
    ");

    $statement->bind_param(
        "ssisiiissss",
        $_POST['nonota'], // nonota
        $today, // tgl
        $customer->customer_id, // id_customer
        $customer->nama, // nama_customer
        $_POST['qty'], // total_qty,
        $_POST['total'], // total
        $_POST['bayar'], // total
        $timestamp, // created_at
        $_SESSION['user']['nama'], // created_by
        $timestamp, // updated_at
        $_SESSION['user']['nama'] // updated_by
    );
    $statement->execute();

    // Update total order
    $q = "
        UPDATE customers
        SET total_order = total_order + 1
        WHERE customer_id = ?
    ";

    $statement = $db->prepare($q);
    $statement->bind_param(
        "i",
        $customer->customer_id,
    );
    $statement->execute();

    $result->status = "S";
    $result->message = "Transaksi berhasil!";
    $result->data = null;
} catch (Exception $ex) {
    $result->status = "E";
    $result->message = "Terjadi kesalahan!";
    $result->data = $ex->getMessage();
};
exit(json_encode($result, JSON_PRETTY_PRINT));
