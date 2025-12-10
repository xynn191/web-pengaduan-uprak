<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config/koneksi.php';

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if (empty($nama_lengkap) || empty($username) || empty($email) || empty($password)) {
        header("Location: register.php?pesan=isi_semua");
        exit();
    }

    if ($password !== $password2) {
        header("Location: register.php?pesan=password_tidak_cocok");
        exit();
    }

    $cek_user = "SELECT username FROM users WHERE username = ?";
    $stmt_cek = mysqli_prepare($koneksi, $cek_user);

    if ($stmt_cek) {
        mysqli_stmt_bind_param($stmt_cek, "s", $username);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);

        if (mysqli_stmt_num_rows($stmt_cek) > 0) {
            mysqli_stmt_close($stmt_cek);
            header("Location: register.php?pesan=username_ada");
            exit();
        }
        mysqli_stmt_close($stmt_cek);
    } else {
        die("Error pada penyiapan statement cek user: " . mysqli_error($koneksi));
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (nama_lengkap, username, email, password, role) VALUES (?, ?, ?, ?, 'pelapor')";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $nama_lengkap, $username, $email, $hashed_password);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: login.php?pesan=daftar");
        } else {
            die("Error saat mengeksekusi query insert: " . mysqli_stmt_error($stmt));
        }
    } else {
        die("Error pada penyiapan statement insert: " . mysqli_error($koneksi));
    }
    
    exit();
} else {
    header("Location: register.php");
    exit();
}
?>