<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CAR</title>
    <link rel="icon" href="img/logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

    <style>
        body {
            transition: .3s;
        }

        body.light-mode {
            background-color: white;
            color: black;
        }

        .light-mode .navbar {
            background-color: white !important;
        }

        .light-mode .card {
            background-color: white;
            color: black;
        }

        body.dark-mode {
            background-color: grey;
            color: white;
        }

        .dark-mode .navbar {
            background-color: grey !important;
        }

        .dark-mode .card {
            background-color: grey;
            color: white;
        }

        .theme-btn {
            border: none;
            padding: 8px 10px;
            border-radius: 5px;
            margin-left: 8px;
            cursor: pointer;
            font-size: 20px;
        }
    </style>
</head>

<body class="light-mode">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">JDM CAR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>
                </ul>

                <button id="lightBtn" class="theme-btn">
                    <i class="bi bi-brightness-high-fill"></i>
                </button>
                <button id="darkBtn" class="theme-btn">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>

            </div>
        </div>
    </nav>
    <!-- nav end -->

    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start ">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-item-center">
                <img src="img/banner1.jpg" class="img-fluid" width="300" />
                <div>
                    <h1 class="fw-bold display-4"> JDM (Japanese Domestic Market) CAR</h1>
                    <h4 class="lead display-6"> Mobil, suku cadang, atau aksesori yang dibuat sesuai standar dan
                        kebutuhan pasar Jepang.</h4>

                    <span id="tanggal">02/12/2025</span>
                    <span id="jam">23:52:50</span>

                </div>
            </div>
        </div>
    </section>

    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>

            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql); 

            while($row = $hasil->fetch_assoc()){ 
 
             ?>
                <!-- col begin -->
                <div class="col">
                    <div class="card h-100">
                        <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />

                        <div class="card-body">
                            <h5 class="card-title"><?= $row["judul"]?></h5>
                            <p class="card-text">
                                S<?= $row["isi"]?>
                            </p>
                        </div>

                        <div class="card-footer">
                            <small class="text-body-secondary">
                                <?= $row["tanggal"]?>
                            </small>
                        </div>
                    </div>
                </div>
                <!-- col end -->
                <?php
                 }
                ?>
            </div>
        </div>
    </section>
    <!-- article end -->


    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Gallery</h1>

            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active"><img src="img/carr1.jpg" class="d-block w-100"></div>
                    <div class="carousel-item"><img src="img/carr2.jpg" class="d-block w-100"></div>
                    <div class="carousel-item"><img src="img/carr4.jpg" class="d-block w-100"></div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

        </div>
    </section>
    <!-- gallery end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
        <div>
            <a href="https://www.instagram.com/whyuudwii_"><i class="bi bi-instagram h2 p-2"></i></a>
        </div>
        <div>Wahyu Dwi K (Wenn Ya) © 2025</div>
    </footer>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript">
        function tampilWaktu() {


            const waktu = new Date();

            const tanggal = waktu.getDate();
            const bulan = waktu.getMonth();
            const tahun = waktu.getFullYear();
            const jam = waktu.getHours();
            const menit = waktu.getMinutes();
            const detik = waktu.getSeconds();

            const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

            const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
            const jam_full = jam + ":" + menit + ":" + detik;

            document.getElementById("tanggal").innerHTML = tanggal_full;
            document.getElementById("jam").innerHTML = jam_full;

        }
        setInterval(tampilWaktu, 1000);

        const darkBtn = document.getElementById("darkBtn");
        const lightBtn = document.getElementById("lightBtn");

        darkBtn.addEventListener("click", () => {
            document.body.classList.add("dark-mode");
            document.body.classList.remove("light-mode");
        });

        lightBtn.addEventListener("click", () => {
            document.body.classList.remove("dark-mode");
            document.body.classList.add("light-mode");
        });
    </script>

</body>

</html>