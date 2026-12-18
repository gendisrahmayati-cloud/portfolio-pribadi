
<?php

$host = "localhost";
$user = "portfolio";
$password = "portfolio123";
$database = "portfolio";

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Koneksi database gagal");
}

$conn->set_charset("utf8mb4");

?>