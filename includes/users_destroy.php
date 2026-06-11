<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil id user dari URL
$id = $_GET['id'];

// Query hapus user
$sql = "DELETE FROM user
        WHERE id_user='$id'";

// Menjalankan query
$result = mysqli_query($conn, $sql);

// Jika berhasil dihapus
if ($result) {

    header("Location: index.php?tab=user");
    exit();

} else {

    echo "User gagal dihapus";
    echo "<br>";
    echo mysqli_error($conn);

}

?>
