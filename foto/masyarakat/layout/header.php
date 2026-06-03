<?php 
  session_start();
  if (!isset($_SESSION['nama'])) {
     die("Anda Harus Login Terlebih Dahulu");
  }

  ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>APPM Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-danger navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><b>Pelaporan Pengaduan Masyarakat</b></a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pengaduan.php">Pengaduan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="lihat_tanggapan.php">tanggapan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="Logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>