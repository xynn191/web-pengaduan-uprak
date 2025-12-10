<?php
require_once 'core/cek_login.php';
if ($_SESSION['role'] != 'pelapor') {
    header("Location: index.php");
    exit();
}
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi_laporan = $_POST['isi_laporan'];
    $id_pelapor = $_SESSION['id'];

    $nama_file = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_file = $_FILES['foto']['tmp_name'];
    $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_file_baru = uniqid() . '.' . $ekstensi;

    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 2048000; 

    if (in_array(strtolower($ekstensi), $allowed_ext) && $ukuran_file <= $max_size) {

        move_uploaded_file($tmp_file, 'assets/foto/' . $nama_file_baru);

        $query = "INSERT INTO pengaduan (id_pelapor, judul, isi_laporan, foto, status) VALUES (?, ?, ?, ?, 'menunggu')";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "isss", $id_pelapor, $judul, $isi_laporan, $nama_file_baru);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: pengaduan_saya.php");
        } else {
            header("Location: buat_pengaduan.php?pesan=gagal");
        }
        exit();
    } else {
        header("Location: buat_pengaduan.php?pesan=file_invalid");
        exit();
    }
} else {
    header("Location: buat_pengaduan.php");
    exit();
}
?>