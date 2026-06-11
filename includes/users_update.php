<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengecek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data dari form
    $id_user = $_POST['id_user'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Jika password diisi
    if (!empty($password)) {

        $password = md5($password);

        $sql = "UPDATE user SET

                    username='$username',
                    password='$password',
                    role='$role'

                WHERE id_user='$id_user'";

    } else {

        $sql = "UPDATE user SET

                    username='$username',
                    role='$role'

                WHERE id_user='$id_user'";

    }

    // Menjalankan query
    $result = mysqli_query($conn, $sql);

    // Jika berhasil update
    if ($result) {

        header("Location: index.php?tab=user");
        exit();

    } else {

        echo "User gagal diupdate";
        echo "<br>";
        echo mysqli_error($conn);

    }

}

?>
