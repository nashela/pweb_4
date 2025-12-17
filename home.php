<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="stylesheet" href="style.css">

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />

      <link rel="icon" href="https://dinus.ac.id/wp-content/uploads/2023/11/LogoUdinus.png" />
  </head>
  <body class="bg-light text-black">
    <nav class="navbar navbar-expand-lg bg-primary-subtle border-bottom sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold text-black" href="#">My Daily Journal</a>
        <button id="light" class="btn btn-light">Light</button>
        <button id="dark" class="btn btn-dark">Dark</button>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
            <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
            <li class="nav-item"><a class="nav-link" href="#about-me">About Me</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="index.php">Logout</a></li>
            <!-- <a class="nav-item text-danger" href="#">My Daily Journal</a> -->
          </ul>
        </div>
      </div>
    </nav>

    <!-- HERO -->
    <section id="hero" class="bg-primary-subtle text-center p-5 text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYpGsOygDHULrjf3jAeO6YcApZt1pTsH0iMA&s" width="250px" style="border-radius: 10px" />
          <div class="me-sm-4">
          <h1 class="fw-bold display-4">
            Create Memories, Save Memories, Everyday
          </h1>
          <h4>
            Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
          </h4>
          <h6>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </h6>
          </div>
        </div>
      </div>
    </section>

    <!-- ARTICLE -->
    <section id="article" class="text-center p-5 bg-schedule">
      <div class="container">
        <h2 class="fw-bold display-5 pb-4 text-primary">Article</h2>

        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">

        <?php
        $result = $conn->query("SHOW TABLES LIKE 'article'");
        if ($result->num_rows > 0) {
          $data = $conn->query("SELECT * FROM article ORDER BY id DESC");
          while ($row = $data->fetch_assoc()) {
        ?>
            <div class="col">
              <div class="card h-100 shadow-sm border-0">
                <img src="uploads/<?= $row['gambar']; ?>" class="card-img-top">
                <div class="card-body">
                  <h5 class="card-title text-primary"><?= $row['judul']; ?></h5>
                  <h6 class="card-text">created by <?= $row['username'] ?></h6>
                  <p class="card-text"><?= substr($row['isi'], 0, 100); ?>...</p>
                </div>
              </div>
            </div>
        <?php
          }
        } else {
          echo "<p class='text-muted'>Belum ada artikel</p>";
        }
        ?>


        </div>
      </div>
    </section>

    <!-- GALLERY -->
    <section id="gallery" class="text-center p-5">
      <h2 class="fw-bold display-5 text-primary">Gallery</h2>

      <div class="container">
        <div class="gallery-images d-flex flex-wrap justify-content-center gap-3">

          <?php
          $gallery = $conn->query("SELECT * FROM gallery");
          while ($g = $gallery->fetch_assoc()) {
          ?>
            <img src="uploads/<?= $g['gambar']; ?>"
                class="card-img-top"
                title="<?= $g['username']; ?>">
          <?php } ?>

        </div>
      </div>
    </section>

    <!-- SCHEDULE -->
    <section id="schedule" class="text-center p-5 bg-schedule">
      <div class="container">
        <h2 class="fw-bold display-5 pb-3 text-primary">Schedule</h2>

        <div class="row g-4 justify-content-center">
          <!-- SENIN -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary-subtle fw-bold">SENIN</div>
              <div class="card-body text-start">
                <ul class="list-unstyled">
                  <li><span class="fw-bold text-primary">07.00 - 09:30</span><br />Sistem Informasi</li>
                  <li><span class="fw-bold text-primary">10:20 - 12.00</span><br />Basis Data</li>
                  <li><span class="fw-bold text-primary">14.00 - 15:50</span><br />PKN</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- SELASA -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary-subtle fw-bold">SELASA</div>
              <div class="card-body text-start">
                <ul class="list-unstyled">
                  <li><span class="fw-bold text-primary">08:40 - 10:20</span><br />Basis Data</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- RABU -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary-subtle fw-bold">RABU</div>
              <div class="card-body text-start">
                <ul class="list-unstyled">
                  <li><span class="fw-bold text-primary">07.00 - 09.30</span><br />Sistem Operasi</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- KAMIS -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary-subtle fw-bold">KAMIS</div>
              <div class="card-body text-start">
                <ul class="list-unstyled">
                  <li><span class="fw-bold text-primary">09.30 - 12.00</span><br />Probabilitas & Statistik</li>
                  <li><span class="fw-bold text-primary">12:30 - 15:00</span><br />Logika Informatika</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- JUMAT -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary-subtle fw-bold">JUMAT</div>
              <div class="card-body text-start">
                <ul class="list-unstyled">
                  <li><span class="fw-bold text-primary">10:20 - 12.00</span><br />Pemrograman Web</li>
                  <li><span class="fw-bold text-primary">12.30 - 15.00</span><br />RPL</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- SABTU -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-header bg-primary-subtle fw-bold">SABTU</div>
              <div class="card-body text-center">
                <p class="text-muted">LIBUR</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section id="about-me" class="bg-primary-subtle p-5">
      <div class="container">
        <div class="row g-4 justify-content-center">
          <h2 class="fw-bold display-5 text-primary text-center mb-5">Kelompok 4</h2>

          <!-- ORANG 1 -->
          <div class="col-md-4 text-center">
            <img src="https://i.pinimg.com/1200x/5f/dd/8f/5fdd8f8d9edef416fca3c1abe91adc88.jpg"
                class="img-fluid rounded-circle shadow-lg mb-3"
                style="object-fit: cover; width: 200px; height: 200px" />

            <h6 class="text-muted">A11.2024.15707</h6>
            <h4 class="fw-bold text-primary">Feraldi Naufal</h4>
            <p class="text-muted">Universitas Dian Nuswantoro</p>
          </div>

          <!-- ORANG 2 -->
          <div class="col-md-4 text-center">
            <img src="https://i.pinimg.com/1200x/72/78/f0/7278f033dd0e512b959a3412cc17d32c.jpg"
                class="img-fluid rounded-circle shadow-lg mb-3"
                style="object-fit: cover; width: 200px; height: 200px" />

            <h6 class="text-muted">A11.2024.15711</h6>
            <h4 class="fw-bold text-primary">Nashela Zahra</h4>
            <p class="text-muted">Universitas Dian Nuswantoro</p>
          </div>

          <!-- ORANG 3 -->
          <div class="col-md-4 text-center">
            <img src="https://i.pinimg.com/1200x/76/df/bb/76dfbb9129c2ec823ef8ac8c9542cd58.jpg"
                class="img-fluid rounded-circle shadow-lg mb-3"
                style="object-fit: cover; width: 200px; height: 200px" />

            <h6 class="text-muted">A11.2024.15719</h6>
            <h4 class="fw-bold text-primary">Muhammad Fawazz</h4>
            <p class="text-muted">Universitas Dian Nuswantoro</p>
          </div>

        </div>
      </div>
    </section>

    <footer id="footer" class="text-center p-4 bg-dark text-white">
      <p>Nashela Afinken ©2025 <span id="currentYear"></span></p>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script>

    window.setTimeout("tampilWaktu()", 1000);

    function tampilWaktu() {
      var waktu = new Date();
      var bulan = waktu.getMonth() + 1;

      setTimeout("tampilWaktu()", 1000);
      document.getElementById("tanggal").innerHTML =
        waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
      document.getElementById("jam").innerHTML =
        waktu.getHours() +
        ":" +
        waktu.getMinutes() +
        ":" +
        waktu.getSeconds();
    }

  document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const lightBtn = document.getElementById("light");
    const darkBtn  = document.getElementById("dark");

    // Light Mode
    lightBtn.addEventListener("click", () => {
      body.classList.remove("dark-mode");
    });

    // Dark Mode
    darkBtn.addEventListener("click", () => {
      body.classList.add("dark-mode");
    });
  });
</script>
  </body>
</html>