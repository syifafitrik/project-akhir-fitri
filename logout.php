<?php
// Check login / belum login
session_start();
include_once('./_helper/config.php');
if (isset($_SESSION['user'])) {
    unset($_SESSION['user']);
}
session_commit();
header("Location: $site_address/login");
?>