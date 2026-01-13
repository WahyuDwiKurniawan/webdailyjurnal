<?php
include "koneksi.php";

/* ======================
   HITUNG JUMLAH ARTICLE
   ====================== */
$sql1 = "SELECT COUNT(*) AS total FROM article";
$hasil1 = $conn->query($sql1);

$data = $hasil1->fetch_assoc();
$jumlah_article = $data['total'];
?>

<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">

    <!-- CARD ARTICLE -->
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-3">
                        <h5 class="card-title">
                            <i class="bi bi-newspaper"></i> Article
                        </h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2">
                            <?= $jumlah_article; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD GALLERY -->
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-3">
                        <h5 class="card-title">
                            <i class="bi bi-camera"></i> Gallery
                        </h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
