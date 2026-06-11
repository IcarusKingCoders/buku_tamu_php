<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil id tamu dari URL
$id = $_GET['id'];

// Query hapus data tamu
$sql = "DELETE FROM tamu
        WHERE id_tamu='$id'";

// Menjalankan query
$result = mysqli_query($conn, $sql);

// Jika berhasil dihapus
if ($result) {

    header("Location: index.php?tab=tamu");
    exit();

} else {

    echo "Data gagal dihapus";
    echo "<br>";
    echo mysqli_error($conn);

}

?>
