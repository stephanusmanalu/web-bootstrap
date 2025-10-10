<?php
$host = "localhost";
$user = "user20232032";
$pass = "xVfRGP";
$db   = "user20232032";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>




