<?php
session_start();

require_once '../core/cek_login.php';
if ($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/koneksi.php';

 $id_pengaduan = $_GET['id'];

 $query_pengaduan = "SELECT p.*, u.nama_lengkap FROM pengaduan p JOIN users u ON p.id_pelapor = u.id WHERE p.id = ?";
 $stmt = mysqli_prepare($koneksi, $query_pengaduan);
mysqli_stmt_bind_param($stmt, "i", $id_pengaduan);
mysqli_stmt_execute($stmt);
 $result_pengaduan = mysqli_stmt_get_result($stmt);
 $pengaduan = mysqli_fetch_assoc($result_pengaduan);

if (!$pengaduan) {
    header("Location: index.php");
    exit();
}

 $query_tanggapan = "SELECT t.*, u.nama_lengkap AS nama_petugas FROM tanggapan t JOIN users u ON t.id_petugas = u.id WHERE t.id_pengaduan = ? ORDER BY t.tgl_tanggapan ASC";
 $stmt_tanggapan = mysqli_prepare($koneksi, $query_tanggapan);
mysqli_stmt_bind_param($stmt_tanggapan, "i", $id_pengaduan);
mysqli_stmt_execute($stmt_tanggapan);
 $hasil_tanggapan = mysqli_stmt_get_result($stmt_tanggapan);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isi_tanggapan = $_POST['isi_tanggapan'];
    $status_baru = $_POST['status'];

    $query_tanggapan_insert = "INSERT INTO tanggapan (id_pengaduan, id_petugas, isi_tanggapan) VALUES (?, ?, ?)";
    $stmt_tanggapan_insert = mysqli_prepare($koneksi, $query_tanggapan_insert);
    mysqli_stmt_bind_param($stmt_tanggapan_insert, "iis", $id_pengaduan, $_SESSION['id'], $isi_tanggapan);
    mysqli_stmt_execute($stmt_tanggapan_insert);

    $query_update = "UPDATE pengaduan SET status = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt_update, "si", $status_baru, $id_pengaduan);
    mysqli_stmt_execute($stmt_update);

    header("Location: index.php?pesan=sukses");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanggapi Pengaduan - SIPMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Kembali ke Dashboard</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Welcome, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Detail dan Tanggapan Pengaduan</h4>
            </div>
            <div class="card-body">
                <p><strong>Pelapor:</strong> <?php echo htmlspecialchars($pengaduan['nama_lengkap']); ?></p>
                <p><strong>Tanggal:</strong> <?php echo date('d-m-Y H:i', strtotime($pengaduan['tgl_pengaduan'])); ?></p>
                <p><strong>Judul:</strong> <?php echo htmlspecialchars($pengaduan['judul']); ?></p>
                <p><strong>Isi Laporan:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($pengaduan['isi_laporan'])); ?></p>
                <?php if($pengaduan['foto']): ?>
                    <p><strong>Foto:</strong></p>
                    <img src="../assets/foto/<?php echo $pengaduan['foto']; ?>" class="img-fluid" style="max-width: 300px;">
                <?php endif; ?>
                <hr>
                
                <h5>Riwayat Tanggapan</h5>
                <?php if(mysqli_num_rows($hasil_tanggapan) > 0): ?>
                    <?php while($tanggapan = mysqli_fetch_assoc($hasil_tanggapan)): ?>
                        <div class="alert alert-secondary">
                            <strong><?php echo htmlspecialchars($tanggapan['nama_petugas']); ?></strong> - <small><?php echo date('d-m-Y H:i', strtotime($tanggapan['tgl_tanggapan'])); ?></small>
                            <p><?php echo nl2br(htmlspecialchars($tanggapan['isi_tanggapan'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Belum ada tanggapan.</p>
                <?php endif; ?>
                <hr>

                <form action="tanggapi.php?id=<?php echo $id_pengaduan; ?>" method="post">
                    <div class="mb-3">
                        <label for="isi_tanggapan" class="form-label">Berikan Tanggapan</label>
                        <textarea class="form-control" id="isi_tanggapan" name="isi_tanggapan" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Update Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="proses" <?php echo ($pengaduan['status'] == 'proses') ? 'selected' : ''; ?>>Proses</option>
                            <option value="selesai">Selesai</option>
                            <option value="tolak">Tolak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Tanggapan</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>