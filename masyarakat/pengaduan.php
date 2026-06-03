<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['nik'])) {
    header("Location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>APPM | Pengaduan</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top shadow">
  <div class="container">
    
    <a class="navbar-brand fw-bold" href="index.php">
      Pelaporan Pengaduan Masyarakat
    </a>

    <button class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navbarNav">

      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" href="pengaduan.php">
            Pengaduan
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="logout.php">
            Logout
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5 pt-5">

  <div class="row g-4">

    <!-- FORM -->
    <div class="col-lg-8">

      <div class="card shadow border-0">

        <div class="card-body">

          <h3 class="mb-4">
            Masukan Data Sesuai Dengan Kejadian
          </h3>

          <form action="data/simpan_pengaduan.php" 
                method="POST" 
                enctype="multipart/form-data">

            <!-- TANGGAL -->
            <div class="mb-3">

              <label class="form-label">
                Tanggal Kejadian
              </label>

              <input type="date"
                     name="tgl_pengaduan"
                     class="form-control"
                     value="<?php echo date('Y-m-d'); ?>"
                     readonly>

            </div>

            <!-- NIK -->
            <div class="mb-3">

              <label class="form-label">
                NIK - Nomor Induk Kependudukan
              </label>

              <input type="text"
                     name="nik"
                     class="form-control"
                     value="<?= $_SESSION['nik'] ?? ''; ?>"
                     readonly>

            </div>

            <!-- KRONOLOGI -->
            <div class="mb-3">

              <label class="form-label">
                Kronologi Kejadian
              </label>

              <textarea name="isi_laporan"
                        class="form-control"
                        rows="5"
                        placeholder="Masukan detail kejadian..."
                        required></textarea>

            </div>

            <!-- FOTO -->
            <div class="mb-4">

              <label class="form-label">
                Upload Foto Kejadian
              </label>

              <input type="file"
                     name="foto"
                     class="form-control"
                     accept="image/*"
                     required>

            </div>

            <!-- BUTTON -->
            <button type="submit" 
                    class="btn btn-danger w-100">

              Kirim Laporan

            </button>

          </form>

        </div>
      </div>
    </div>

    <!-- BERITA -->
    <div class="col-lg-4">

      <div class="card bg-primary text-white shadow border-0">

        <div class="card-body">

          <h4 class="mb-4">
            Berita Terkini
          </h4>

          <div class="card text-dark mb-3">

            <div class="card-body">

              <p class="card-text">
                Belum ada berita terbaru
              </p>

            </div>
          </div>

          <div class="card text-dark">

            <div class="card-body">

              <p class="card-text">
                Silakan cek kembali nanti
              </p>

            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>

<!-- FOOTER -->
<footer class="bg-danger text-white text-center mt-5">

  <p class="py-4 mb-0">
    @ Aplikasi Pelaporan Pengaduan Masyarakat
  </p>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>