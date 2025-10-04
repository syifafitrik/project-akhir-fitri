<?php

// setting database
$db_server = "localhost:3306";
$db_username = "root";
$db_password = "";
$db_name = "db_pos";

// Create connection
$db = new mysqli($db_server, $db_username, $db_password, $db_name);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully";
