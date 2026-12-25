<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link 
    rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      /* Smooth transition when switching themes */
      body, section, .card, nav, footer {
        transition: background-color 0.3s ease, color 0.3s ease;
      }

      /* Dark mode custom overrides for specific sections */
      [data-bs-theme="dark"] #hero,
      [data-bs-theme="dark"] #gallery,
      [data-bs-theme="dark"] #about {
        background-color: #2b3035 !important;
        color: #f8f9fa !important;
      }

      [data-bs-theme="dark"] #schedule {
        background-color: #212529 !important;
        color: #f8f9fa !important;
      }

      [data-bs-theme="dark"] #schedule .card {
        background-color: #2b3035 !important;
        color: #f8f9fa !important;
        border: 1px solid #3c4146 !important;
      }

      [data-bs-theme="dark"] #schedule p,
      [data-bs-theme="dark"] #schedule span.fw-bold {
        color: #f8f9fa !important;
      }

      [data-bs-theme="dark"] #schedule .badge {
        background-color: #0d3c61 !important;
        color: #6ea8fe !important;
      }

      [data-bs-theme="dark"] #about p {
        color: #e9ecef !important;
      }

      [data-bs-theme="dark"] footer .bi {
        color: #f8f9fa !important;
      }
    </style>
  </head>
  <body>
  <!-- nav begin -->
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">My Daily Journal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-warning">
        <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#about">About Me</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
        </li>
      </ul>
      <div class="d-flex gap-2 ms-lg-3 mt-2 mt-lg-0">
        <button class="btn btn-dark" id="dark" type="button">
          <i class="bi bi-moon-stars-fill"></i> Dark
        </button>
        <button class="btn btn-danger" id="light" type="button">
          <i class="bi bi-sun-fill"></i> Light
        </button>
      </div>
    </div>
  </div>
</nav>
<!-- nav end -->
<!-- hero begin -->
<section id="hero" class="text-center p-5 bg-warning-subtle text-sm-start">
  <div class="container">
    <div class="d-sm-flex flex-row-reverse align-items-center">
      <img src="img/gambar.png" class="img-fluid" width="300" />
      <div>
        <h1 class="fw-bold display-4">
          Ceritamu, Gaya Kamu
        </h1>
        <h4 class="lead display-6">
          Dari hal random sampai pencapaian kecilmu, catat semuanya biar tetap terekam rapi.
        </h4>
        <span id="tanggal"></span>
        <span id="jam"></span>
      </div>
    </div>
  </div>
</section>
<!-- hero end -->
<!-- article begin -->
<section id="article" class="text-center p-5">
    <div class="container">
    <h1 class="fw-bold display-4 pb-3">Article</h1>
<div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
 <?php
  $sql = "SELECT * FROM article ORDER BY tanggal DESC";
  $hasil = $conn->query($sql);

  while($row = $hasil->fetch_assoc()){ 
  ?>
  <!-- col begin -->
  <div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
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
<section id="gallery" class="text-center p-5 bg-warning-subtle">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3 ">Gallery</h1>
<div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/gambar1.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item active">
      <img src="img/gambar2.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/gambar3.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/gambar4.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/gambar5.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/gambar6.png" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div>

</section>
<!-- gallery end -->
<!-- schedule begin -->
<section id="schedule" class="text-center p-5" style="background-color: #f8f9fa;">
    <div class="container">
        <h1 class="fw-bold display-4 pb-4" style="font-family: 'Segoe UI', Tahoma, sans-serif; letter-spacing: -0.5px;">Schedule</h1>
        <div class="row g-4 justify-content-center">

            <!-- Card: Senin -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge rounded-pill me-2" style="background-color: #e8f4fd; color: #2c7be5; font-size: 0.75rem; font-weight: 600; padding: 6px 12px;">Senin</span>
                        </div>
                        <p class="mb-0" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            Libur kuliah. Fokus kerja dari siang sampai malam.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card: Selasa -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge rounded-pill me-2" style="background-color: #e8f4fd; color: #2c7be5; font-size: 0.75rem; font-weight: 600; padding: 6px 12px;">Selasa</span>
                        </div>
                        <p class="mb-2" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Pagi &ndash; Siang:</span> Kuliah di kampus
                        </p>
                        <p class="mb-0" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Siang &ndash; Malam:</span> Kerja di kedai Minuman
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card: Rabu -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge rounded-pill me-2" style="background-color: #e8f4fd; color: #2c7be5; font-size: 0.75rem; font-weight: 600; padding: 6px 12px;">Rabu</span>
                        </div>
                        <p class="mb-2" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Pagi &ndash; Siang:</span> Kuliah di kampus
                        </p>
                        <p class="mb-0" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Siang &ndash; Malam:</span> Kerja di kedai Minuman
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card: Kamis - Jumat -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge rounded-pill me-2" style="background-color: #e8f4fd; color: #2c7be5; font-size: 0.75rem; font-weight: 600; padding: 6px 12px;">Kamis &ndash; Jumat</span>
                        </div>
                        <p class="mb-2" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Pagi &ndash; Siang:</span> Kuliah di kampus
                        </p>
                        <p class="mb-0" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Siang &ndash; Malam:</span> Kerja di kedai Minuman
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card: Sabtu -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge rounded-pill me-2" style="background-color: #e8f4fd; color: #2c7be5; font-size: 0.75rem; font-weight: 600; padding: 6px 12px;">Sabtu</span>
                        </div>
                        <p class="mb-2" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Pagi &ndash; Siang:</span> Kerja di kedai Minuman Matcha
                        </p>
                        <p class="mb-0" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.92rem; font-weight: 500; color: #555; line-height: 1.75;">
                            <span class="fw-bold" style="color: #333;">Malam:</span> Ibadah di gereja
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- schedule end -->
<!-- about begin -->
<section id="about" class="text-center p-5 bg-warning-subtle text-sm-start">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-center">About me</h1>
        <div class="d-sm-flex align-items-center">
            <img src="img/aku.png" class="rounded-circle object-fit-cover me-4 flex-shrink-0 shadow" width="200" height="200" />
            <div class="mt-3 mt-sm-0">
                <h4 class="fw-bold mb-1" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 1.35rem; letter-spacing: 0.4px;">
                    Jeremia Wahyu Budiyono
                </h4>
                <p class="fw-semibold text-secondary mb-3" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.95rem; letter-spacing: 0.3px;">
                    Informatics Student &bull; Coffee &amp; Tech Enthusiast
                </p>
                <p class="mb-0" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.95rem; font-weight: 500; line-height: 1.8; color: #3a3a3a;">
                    Berbasis di Semarang. Sehari-hari menyeimbangkan ritme antara dunia perkuliahan, pekerjaan, dan eksplorasi teknologi.
                    Website ini adalah sudut rehatku buat menumpahkan cerita harian, lagu favorit, dan catatan kecil di sela kesibukan.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- about end -->
<!-- footer begin -->
<footer class="text-center p-5">
  <div>
    <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
    <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
  </div>
  <div>My Daily Journal&copy; 2026</div>

</footer>
<!-- footer end -->
<!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
      var waktu = new Date();
      var tanggal = waktu.getDate();
      var bulan = waktu.getMonth();
      var tahun = waktu.getFullYear();
      var jam = waktu.getHours();
      var menit = waktu.getMinutes();
      var detik = waktu.getSeconds();

      var arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

      const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
      const jam_full = jam + ":" + menit + ":" + detik;
  
      document.getElementById("tanggal").innerHTML = tanggal_full;
      document.getElementById("jam").innerHTML = jam_full;
      }

      setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript"> 
      const backToTop = document.getElementById("backToTop");
      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  </script>
  <!-- Theme Switcher Script -->
  <script type="text/javascript">
    const btnDark = document.getElementById("dark");
    const btnLight = document.getElementById("light");

    function setDarkTheme() {
      document.documentElement.setAttribute("data-bs-theme", "dark");
      document.body.setAttribute("data-bs-theme", "dark");
      localStorage.setItem("theme", "dark");
    }

    function setLightTheme() {
      document.documentElement.setAttribute("data-bs-theme", "light");
      document.body.setAttribute("data-bs-theme", "light");
      localStorage.setItem("theme", "light");
    }

    btnDark.addEventListener("click", setDarkTheme);
    btnLight.addEventListener("click", setLightTheme);

    btnDark.onclick = setDarkTheme;
    btnLight.onclick = setLightTheme;

    // Muat tema yang tersimpan (opsional, default: light)
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme === "dark") {
      setDarkTheme();
    }
  </script>
  </body>
</html>