<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit;
}

include_once('./../../_helper/config.php');
if (isset($_SESSION['user'])) {
    header("Location: $site_address");
}

include_once("./../../_helper/database.php");

$request = file_get_contents('php://input');
$param = json_decode($request);
$result = new stdClass;

if (empty($param)) {
    $result->status = "E";
    $result->message = "Data tidak boleh kosong!";
    $result->data = null;
    exit(json_encode($result, JSON_PRETTY_PRINT));
}

try {
    $q = "
        SELECT
            nama, username, password,
            role, is_delete
        FROM admins a
        WHERE a.username = ? AND a.is_delete = 0
    ";

    $statement = $db->prepare($q);
    $statement->bind_param("s", $param->username);
    $statement->execute();
    $db_res = $statement->get_result();
    $user = $db_res->fetch_object();

    if (!$user) {
        $result->status = "E";
        $result->message = "Username atau password salah.<br>Silakan cek kembali!";
        $result->data = null;
    } else {
        if (password_verify($param->password, $user->password)) {
            session_start();
            $_SESSION['user'] = [
                'nama' => $user->nama,
                'role' => isset($user->role) ? $user->role : '',
            ];
            session_commit();

            $result->status = "S";
            $result->message = "Login berhasil!<br>Selamat datang {$user->nama}!";
            $result->data = null;
        } else {
            $result->status = "E";
            $result->message = "Username atau password salah.<br>Silakan cek kembali!";
            $result->data = null;
        }
    }
} catch (Exception $ex) {
    $result->status = "E";
    $result->message = "Terjadi kesalahan!";
    $result->data = $ex->getMessage();
};

exit(json_encode($result, JSON_PRETTY_PRINT));
