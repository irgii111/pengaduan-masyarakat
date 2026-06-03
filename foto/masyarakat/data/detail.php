<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>APPM | Detail Pengaduan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="row">
        <div class="col">

            <h2>Detail Pengaduan</h2>

            <a href="../lihat_tanggapan.php"
               class="btn btn-primary mb-3">

               Kembali

            </a>

        </div>
    </div>

    <div class="row">

        <div class="col">

        <?php

        require '../../koneksi/koneksi.php';

        // Cek apakah id ada
        if(isset($_GET['id'])){

            $id = $_GET['id'];

            // Query detail pengaduan
            $sql = mysqli_query($koneksi,
                "SELECT * FROM pengaduan
                 WHERE id_pengaduan='$id'"
            );

            // Ambil data
            $data = mysqli_fetch_array($sql);

            // Cek data ditemukan
            if(mysqli_num_rows($sql) > 0){

        ?>

            <div class="card mb-3">

                <img src="../../foto/<?php echo $data['foto']; ?>"
                     class="" height="300" alt="Foto Pengaduan">

                <div class="card-body">

                    <h5 class="card-title">
                        NIK : <?php echo $data['nik']; ?>
                    </h5>

                    <p class="card-text">
                        <?php echo $data['isi_laporan']; ?>
                    </p>

                    <p class="card-text">

                        <small class="text-muted">
                            Status : <?php echo $data['status']; ?>
                        </small>

                    </p>

                </div>
            </div>

        <?php

            } else {

                echo "
                <div class='alert alert-danger'>
                    Data tidak ditemukan
                </div>
                ";
            }

        } else {

            echo "
            <div class='alert alert-warning'>
                ID pengaduan tidak ditemukan
            </div>
            ";
        }

        ?>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>