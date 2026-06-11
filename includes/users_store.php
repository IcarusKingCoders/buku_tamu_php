<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengecek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data dari form
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    // Query simpan user
    $sql = "INSERT INTO user
    (
        username,
        password,
        role
    )
    VALUES
    (
        '$username',
        '$password',
        '$role'
    )";

    // Menjalankan query
    $result = mysqli_query($conn, $sql);

    // Jika berhasil disimpan
    if ($result) {

        header("Location: index.php?tab=user");
        exit();

    } else {

        echo "User gagal disimpan";
        echo "<br>";
        echo mysqli_error($conn);

    }

}

?>
