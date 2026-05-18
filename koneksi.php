<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinik_sehat_sentosa";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Gagal konek ke database: " . mysqli_connect_error());
}
?>
