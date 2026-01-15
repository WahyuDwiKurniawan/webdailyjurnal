<?php
include "koneksi.php";

/* ======================
   HITUNG JUMLAH ARTICLE
   ====================== */
$hasilarticle = $conn->query("SELECT id FROM article");
$jumlah_article = $hasilarticle->num_rows;

$hasilgallery = $conn->query("SELECT id FROM gallery");
$jumlah_gallery = $hasilgallery->num_rows;

$username = $_SESSION['username'];


$qUser = $conn->prepare("SELECT foto FROM user WHERE username = ?");
$qUser->bind_param("s", $username);
$qUser->execute();
$user = $qUser->get_result()->fetch_assoc();

$foto = $user['foto'] ?? 'default.png';
?>

<div class="container text-center">

    <p class="fs-5 mt-4">Selamat Datang,</p>
    <h3 class="fw-bold text-dark"><?= $username; ?></h3>

    <!-- FOTO PROFIL -->
    <img src="img/<?= $foto; ?>"
         class="rounded-circle my-3"
         width="160" height="160"
         style="object-fit:cover;">

    <!-- CARD STATISTIK -->
    <div class="row justify-content-center mt-4 g-4">

    <!-- CARD ARTICLE -->
    <div class="col-auto">
        <div class="card border border-dark border-4 mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-3">
                        <h5 class="card-title">
                            <i class="bi bi-newspaper"></i> Article
                        </h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-dark fs-2">
                            <?= $jumlah_article; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD GALLERY -->
    <div class="col-auto">
        <div class="card border border-dark border-4 mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-3">
                        <h5 class="card-title">
                            <i class="bi bi-camera"></i> Gallery
                        </h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-dark fs-2">
                            <?=$jumlah_gallery; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>
