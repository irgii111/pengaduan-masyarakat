<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>APPM | Registrasi</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">

  <!-- AdminLTE -->
  <link rel="stylesheet" href="AdminLTE-3.2.0/dist/css/adminlte.min.css">

  <!-- Background -->
  <style>
    .login-page {
      background: url('masyarakat/img/pengaduan2.jpg') no-repeat center center fixed;
      background-size: cover;
    }
    .card {
      background: rgba(255,255,255,0.95);
      border-radius: 10px;
    }
  </style>
</head>

<body class="hold-transition login-page">

<div class="login-box">

  <div class="card card-outline card-dark">

    <div class="card-header text-center">
      <h3><b>REGISTRASI AKUN</b></h3>
      <p>Pelaporan Pengaduan Masyarakat</p>
    </div>

    <div class="card-body">
      <p class="login-box-msg">Silakan isi data untuk membuat akun</p>

      <!-- FORM -->
      <form action="simpan_myk.php" method="POST">

        <div class="input-group mb-3">
          <input type="text" name="nik" class="form-control" placeholder="NIK" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-id-card"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user-circle"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="telp" class="form-control" placeholder="Nomor Handphone" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-success btn-block">Daftar</button>
          </div>
        </div>

      </form>

      <!-- LINK LOGIN -->
      <div class="text-center mt-3">
        <hr>
        <span>Sudah mempunyai akun?</span><br>
        <a href="index.php">Klik disini untuk login</a>
      </div>

    </div>
  </div>

</div>

<!-- JS -->
<script src="AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>
<script src="AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>

</body>
</html>