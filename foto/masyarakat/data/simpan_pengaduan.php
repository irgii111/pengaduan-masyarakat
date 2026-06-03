<?php

require '../../koneksi/koneksi.php';

// Ambil data form
$tgl  = $_POST['tgl_pengaduan'];
$nik  = $_POST['nik'];
$isi  = $_POST['isi_laporan'];

$ft   = $_FILES['foto']['name'];
$file = $_FILES['foto']['tmp_name'];

$st   = '0';

// Simpan ke database
$sql = mysqli_query($koneksi,
    "INSERT INTO pengaduan 
    (tgl_pengaduan, nik, isi_laporan, foto, status)

    VALUES
    ('$tgl', '$nik', '$isi', '$ft', '$st')"
);

// Upload file
move_uploaded_file($file, "../../foto/".$ft);

// Cek berhasil atau tidak
if ($sql) {
?>

<script type="text/javascript">

    alert("Data laporan berhasil disimpan");

    document.location.href="../lihat_tanggapan.php";

</script>

<?php

} else {

?>

<script type="text/javascript">

    alert("Data laporan gagal disimpan");

    document.location.href="../pengaduan.php";

</script>

<?php

}
?>