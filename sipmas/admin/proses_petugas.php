<?php
session_start();

require_once '../core/cek_login.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];
    $id = $_POST['id'];
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password']; 

    if ($aksi == 'tambah') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, 'petugas')";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hashed_password);
        mysqli_stmt_execute($stmt);
        $pesan = "tambah_berhasil";

    } elseif ($aksi == 'update') {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET nama_lengkap = ?, username = ?, password = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $hashed_password, $id);
        } else {
            $query = "UPDATE users SET nama_lengkap = ?, username = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $username, $id);
        }
        mysqli_stmt_execute($stmt);
        $pesan = "update_berhasil";
    }
    header("Location: kelola_petugas.php?pesan=" . $pesan);
    exit();
}

if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id_hapus = $_GET['id'];
    $query = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);
    mysqli_stmt_execute($stmt);
    header("Location: kelola_petugas.php?pesan=hapus_berhasil");
    exit();
}
?>