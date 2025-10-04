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

if (empty($param->nama)) {
    $result->status = "E";
    $result->message = "Nama tidak boleh kosong!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

if (empty($param->username)) {
    $result->status = "E";
    $result->message = "Username tidak boleh kosong!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

if (empty($param->password)) {
    $result->status = "E";
    $result->message = "Password tidak boleh kosong!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

if (empty($param->role)) {
    $result->status = "E";
    $result->message = "Role tidak boleh kosong!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

// If param validation passed
try {
    // Prepare for data
    $input_data = new stdClass;
    $input_data->nama = ucwords(strtolower($param->nama));
    $input_data->username = strtolower($param->username);
    $input_data->password = password_hash($param->password, PASSWORD_BCRYPT);
    $input_data->role = strtoupper($param->role);
    $input_data->created_at = date('Y-m-d H:i:s');
    $input_data->created_by = $_SESSION['nama'] ?? "Sistem";
    $input_data->updated_at = date('Y-m-d H:i:s');
    $input_data->updated_by = $_SESSION['nama'] ?? "Sistem";

    $q = "
        SELECT * FROM admins
        WHERE username = ?
    ";
    $statement = $db->prepare($q);
    $statement->bind_param("s", $input_data->username);
    $statement->execute();
    $duplicate = $statement->get_result();
    if (count($duplicate->fetch_all(1)) > 0){
        $result->status = "E";
        $result->message = "Data user sudah ada!";
        $result->data = null;
        exit(json_encode($result, JSON_PRETTY_PRINT));
    }

    $q = "
        INSERT INTO admins
        (nama, username, password, role, created_at, created_by, updated_at, updated_by)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?)
    ";
    $statement = $db->prepare($q);
    $statement->bind_param(
        "ssssssss",
        $input_data->nama,
        $input_data->username,
        $input_data->password,
        $input_data->role,
        $input_data->created_at,
        $input_data->created_by,
        $input_data->updated_at,
        $input_data->updated_by,
    );
    $statement->execute();
    $db_res = $statement->get_result();

    $result->status = "S";
    $result->message = "Berhasil menambahkan data user!";
    $result->data = null;
} catch (Exception $ex) {
    $result->status = "E";
    $result->message = "Terjadi kesalahan!";
    $result->data = $ex->getMessage();
};

exit(json_encode($result, JSON_PRETTY_PRINT));
