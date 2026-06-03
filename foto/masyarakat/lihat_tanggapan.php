<?php
include 'layout/header.php';
?>

<div class="container">
    <div class="row" style="margin-top: 5rem;">
        <div class="col">
            <h3>lihat tanggapan</h3>
        </div>
    </div>

<div class="row">
    <table class="table">
        <thead class="table-secondary">
            <tr>
                <th scope="col">ID Pengaduan</th>
                <th scope="col">TGL Pengaduan</th>
                <th scope="col">NIK</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>

        <tbody>
       <?php 
           require '../koneksi/koneksi.php';

            $sql = mysqli_query($koneksi, "SELECT * FROM pengaduan, tanggapan
                                           WHERE id_pengaduan='$_GET[id]'
                                           and tanggapan.id_pengaduan=pengaduan.id_pengaduan")

            $cek = mysqli_num_rows($sql);

            if ($cek < 1) {
                echo "<font color='red'>Maaf, Data Anda Masih Dalam Antrean</font>";
            } else {

                if ($hasil = mysqli_fetch_array($sql)) {
       ?>
         
            <tr>
                <th scope="row"><?php echo $hasil['id_pengaduan']; ?></th>
                <td><?php echo $hasil['tgl_pengaduan']; ?></td>
                <td><?php echo $hasil['nik']; ?></td>
                <td>
                    <a href="data/detail.php?id=<?php echo $hasil['id_pengaduan']; ?>" class="btn btn-success bi-info-square-fill">
                        Detail
                    </a>

                    <a href="data/lihat_tanggapan.php?id=<?php echo $hasil['id_pengaduan']; ?>" class="btn btn-info text-white bi-hdd-fill">
                        Tanggapan
                    </a>
                </td>
            </tr>

        <?php 
                }
            }
        ?>
        </tbody>

    </table>
</div>
</div>

<?php
include 'layout/footer.php';
?>