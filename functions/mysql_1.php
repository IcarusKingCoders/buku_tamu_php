<?php

$username = "root";
$password = "";
$hostname = "localhost";
$dbname = "buku_tamu_instansi";
$port = 3306;

// koneksi mysql
$conn = mysqli_connect(
    $hostname,
    $username,
    $password,
    $dbname,
    $port
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// pilih database
mysqli_select_db($conn, $dbname);

?>
