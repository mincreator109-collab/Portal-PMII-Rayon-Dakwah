<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pmii_dakwah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

define('ADMIN_RESET_EMAIL', 'mincreator109@gmail.com');
?>
