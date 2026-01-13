<?php
// memulai session
session_start();

// koneksi database
include "koneksi.php";

// jika sudah login, langsung ke admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

// variabel pesan
$pesan = "";

// proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userInput = trim($_POST["user"]);
    $passInput = trim($_POST["pass"]);

    // validasi kosong
    if ($userInput == "" || $passInput == "") {
        $pesan = "<div class='alert alert-danger'>Username dan Password wajib diisi</div>";
    } else {

        // enkripsi password (HARUS sama dengan di database)
        $password = md5($passInput);

        // prepared statement
        $stmt = $conn->prepare("
            SELECT * FROM user 
            WHERE username = ? AND password = ?
        ");
        $stmt->bind_param("ss", $userInput, $password);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $row = $hasil->fetch_assoc();

        // cek hasil
        if ($row) {
            $_SESSION['username'] = $row['username'];
            header("location:admin.php");
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Username atau Password salah</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>JDM</title>

    <link rel="icon" href="img/logo.png" />

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    />
</head>

<body class="bg-danger-subtle">
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-6 m-auto">
                <div class="card border-0 shadow rounded-5">
                    <div class="card-body px-4 py-5">

                        <div class="text-center mb-4">
                            <i class="bi bi-person-circle display-4"></i>
                            <p class="fs-5 mt-2">JDM CAR</p>
                        </div>

                        <!-- PESAN ERROR -->
                        <?= $pesan; ?>

                        <!-- FORM LOGIN -->
                        <form method="POST">
                            <div class="mb-3">
                                <input
                                    type="text"
                                    name="user"
                                    class="form-control form-control-lg rounded-pill"
                                    placeholder="Username"
                                />
                            </div>

                            <div class="mb-4">
                                <input
                                    type="password"
                                    name="pass"
                                    class="form-control form-control-lg rounded-pill"
                                    placeholder="Password"
                                />
                            </div>

                            <div class="d-grid">
                                <button
                                    type="submit"
                                    class="btn btn-danger btn-lg rounded-pill"
                                >
                                    Login
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
