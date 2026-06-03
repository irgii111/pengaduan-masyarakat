<?php
session_start();

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "appm"; // Nama database sudah benar 'appm'

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// ========================================================
// 1. CEK LOGIN UNTUK ADMIN DAN PETUGAS (Tabel: petugas)
// ========================================================
$query_petugas = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$username'");

if (mysqli_num_rows($query_petugas) > 0) {
    $data = mysqli_fetch_assoc($query_petugas);

    if ($password == $data['password']) {
        // Buat Session
        $_SESSION['id_user']  = $data['id_petugas']; // Pastikan nama kolom ID di tabel petugas adalah id_petugas
        $_SESSION['username'] = $data['username'];
        $_SESSION['level']    = $data['level'];

        // Arahkan sesuai level
        if ($data['level'] == "admin") {
            header("Location: admin/index.php");
            exit;
        } elseif ($data['level'] == "petugas") {
            header("Location: petugas/index.php");
            exit;
        }
    } else {
        echo "<script>
                alert('Password salah!');
                window.location='login.php';
              </script>";
    }

// ========================================================
// 2. CEK LOGIN UNTUK MASYARAKAT (Tabel: masyarakat)
// ========================================================
} else {
    $query_masyarakat = mysqli_query($conn, "SELECT * FROM masyarakat WHERE username='$username'");

    if (mysqli_num_rows($query_masyarakat) > 0) {
        $data = mysqli_fetch_assoc($query_masyarakat);

        if ($password == $data['password']) {
            // Buat Session
            $_SESSION['id_user']  = $data['nik']; // Biasanya ID di tabel masyarakat adalah 'nik'
            $_SESSION['username'] = $data['username'];
            $_SESSION['level']    = "masyarakat"; // Set manual karena di tabel masyarakat biasanya tidak ada kolom level

            // Arahkan ke halaman masyarakat
            header("Location: masyarakat/index.php");
            exit;
        } else {
            echo "<script>
                    alert('Password salah!');
                    window.location='login.php';
                  </script>";
        }
    } else {
        // Jika username tidak ditemukan di kedua tabel
        echo "<script>
                alert('Username tidak ditemukan!');
                window.location='login.php';
              </script>";
    }
}

mysqli_close($conn);
?>