<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

 $id_pengaduan = $_GET['id'];
 $id_user = $_SESSION['id'];
 $role_user = $_SESSION['role'];

 $query_pengaduan = "SELECT id_pelapor, foto FROM pengaduan WHERE id = ?";
 $stmt = mysqli_prepare($koneksi, $query_pengaduan);
mysqli_stmt_bind_param($stmt, "i", $id_pengaduan);
mysqli_stmt_execute($stmt);
 $result_pengaduan = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result_pengaduan) !== 1) {
    header("Location: index.php");
    exit();
}

 $data_pengaduan = mysqli_fetch_assoc($result_pengaduan);
 $id_pelapor_asli = $data_pengaduan['id_pelapor'];
 $nama_foto = $data_pengaduan['foto'];

 $izin_hapus = false;
if ($role_user == 'admin' || $role_user == 'petugas') {
    $izin_hapus = true;
} elseif ($role_user == 'pelapor' && $id_user == $id_pelapor_asli) {
    $izin_hapus = true;
}

if (!$izin_hapus) {
    if ($role_user == 'pelapor') {
        header("Location: pengaduan_saya.php?pesan=izin_ditolak");
    } else {
        header("Location: " . $role_user . "/index.php?pesan=izin_ditolak");
    }
    exit();
}

if (!empty($nama_foto)) {
    $file_path = "assets/foto/" . $nama_foto;
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

 $query_hapus = "DELETE FROM pengaduan WHERE id = ?";
 $stmt_hapus = mysqli_prepare($koneksi, $query_hapus);
mysqli_stmt_bind_param($stmt_hapus, "i", $id_pengaduan);

if (mysqli_stmt_execute($stmt_hapus)) {
    if ($role_user == 'pelapor') {
        header("Location: pengaduan_saya.php?pesan=hapus_berhasil");
    } else {
        header("Location: " . $role_user . "/index.php?pesan=hapus_berhasil");
    }
} else {
    if ($role_user == 'pelapor') {
        header("Location: pengaduan_saya.php?pesan=hapus_gagal");
    } else {
        header("Location: " . $role_user . "/index.php?pesan=hapus_gagal");
    }
}

exit();
?>