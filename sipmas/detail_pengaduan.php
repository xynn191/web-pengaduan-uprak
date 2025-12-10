<?php
require_once 'core/cek_login.php';
if ($_SESSION['role'] != 'pelapor') {
    header("Location: index.php");
    exit();
}
require_once 'config/koneksi.php';

 $id_pengaduan = $_GET['id'];

 $query_pengaduan = "SELECT * FROM pengaduan WHERE id = ? AND id_pelapor = ?";
 $stmt = mysqli_prepare($koneksi, $query_pengaduan);
mysqli_stmt_bind_param($stmt, "ii", $id_pengaduan, $_SESSION['id']);
mysqli_stmt_execute($stmt);
 $result_pengaduan = mysqli_stmt_get_result($stmt);
 $pengaduan = mysqli_fetch_assoc($result_pengaduan);

if (!$pengaduan) {
    header("Location: pengaduan_saya.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Detail Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="pengaduan_saya.php">Kembali ke Daftar</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Detail Pengaduan Anda</h4>
            </div>
            <div class="card-body">
                <p><strong>Tanggal:</strong> <?php echo date('d-m-Y H:i', strtotime($pengaduan['tgl_pengaduan'])); ?></p>
                <p><strong>Judul:</strong> <?php echo $pengaduan['judul']; ?></p>
                <p><strong>Isi Laporan:</strong></p>
                <p><?php echo nl2br($pengaduan['isi_laporan']); ?></p>
                <?php if($pengaduan['foto']): ?>
                    <p><strong>Foto:</strong></p>
                    <img src="assets/foto/<?php echo $pengaduan['foto']; ?>" class="img-fluid" style="max-width: 300px;">
                <?php endif; ?>
                <p><strong>Status:</strong> 
                    <span class="badge bg-<?php echo ($pengaduan['status']=='selesai') ? 'success' : 'warning text-dark'; ?>">
                        <?php echo ucfirst($pengaduan['status']); ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</body>
</html>