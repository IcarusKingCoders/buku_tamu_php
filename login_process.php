<?php

// Menjalankan session
session_start();

// Memanggil file koneksi database
include_once __DIR__ . '/functions/mysql_1.php';

// Mengecek apakah form login dikirim menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil username dari form login
    $username = $_POST['username'];

    // Mengubah password menjadi format MD5
    // agar sesuai dengan password yang tersimpan di database
    $password = md5($_POST['password']);

    // Query mencari data user berdasarkan username dan password
    $sql = "SELECT * FROM user
            WHERE username='$username'
            AND password='$password'";

    // Menjalankan query
    $result = mysqli_query($conn, $sql);

    // Mengecek apakah user ditemukan
    if(mysqli_num_rows($result) > 0){

        // Mengambil data user dari database
        $data = mysqli_fetch_assoc($result);

        // Menyimpan username ke dalam session
        $_SESSION['user'] = $data['username'];

        // Menyimpan role ke dalam session
        $_SESSION['role'] = $data['role'];

        // Mengarahkan user ke halaman utama
        header("Location: index.php");
        exit();

    } else {

        // Menampilkan pesan jika login gagal
        echo "
        <script>

            alert('Username atau Password Salah');

            window.location='login.php';

        </script>
        ";

    }

} else {

    // Jika file diakses langsung tanpa form login
    header('Location: login.php');
    exit();

}

?>
