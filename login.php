<?php

// Menjalankan session
session_start();

// Jika user sudah login
if(isset($_SESSION['user'])){

    header("Location: index.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Buku Tamu Digital Instansi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Efek hover card */
.card{

    transition: 0.3s;

}

.card:hover{

    transform: translateY(-3px);

}

</style>

</head>

<body
style="
background: linear-gradient(
135deg,
#0f172a,
#1e40af,
#3b82f6
);
min-height:100vh;
">

<div class="container-fluid">

<div class="row justify-content-center align-items-center min-vh-100">

    <div class="col-md-5 col-lg-4">

        <!-- Card Login -->
        <div class="card border-0 shadow-lg rounded-4">

            <div class="card-body p-5">

                <!-- Judul Sistem -->
                <div class="text-center mb-4">

                    <h2 class="fw-bold text-primary">

                        Buku Tamu Digital Instansi

                    </h2>

                    <p class="text-muted">

                        Silakan login untuk mengakses sistem

                    </p>

                </div>

                <!-- Form Login -->
                <form action="login_process.php" method="POST">

                    <div class="mb-3">

                        <!-- Input Username -->
                        <label class="form-label">

                            Username

                        </label>

                        <input
                            type="text"
                            name="username"
                            class="form-control form-control-lg"
                            placeholder="Masukkan Username"
                            required>

                    </div>

                    <div class="mb-4">

                        <!-- Input Password -->
                        <label class="form-label">

                            Password

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control form-control-lg"
                            placeholder="Masukkan Password"
                            required>

                    </div>

                    <!-- Tombol Login -->
                    <button
                        type="submit"
                        class="btn btn-primary btn-lg w-100">

                        Login

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

</body>

</html>
