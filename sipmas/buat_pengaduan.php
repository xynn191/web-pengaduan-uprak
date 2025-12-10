<?php
require_once 'core/cek_login.php';
if ($_SESSION['role'] != 'pelapor') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Buat Pengaduan Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="pengaduan_saya.php">Kembali ke Pengaduan Saya</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Buat Pengaduan Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'file_invalid'){ ?>
                            <div class="alert alert-danger">Error: Ekstensi file tidak diizinkan atau ukuran file terlalu besar (maks 2MB).</div>
                        <?php } ?>
                        <form action="proses_buat_pengaduan.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Laporan</label>
                                <input type="text" class="form-control" id="judul" name="judul" required>
                            </div>
                            <div class="mb-3">
                                <label for="isi_laporan" class="form-label">Isi Laporan</label>
                                <textarea class="form-control" id="isi_laporan" name="isi_laporan" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Upload Foto (Bukti)</label>
                                <input class="form-control" type="file" id="foto" name="foto" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kirim Pengaduan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>