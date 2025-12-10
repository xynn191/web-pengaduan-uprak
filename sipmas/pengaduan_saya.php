<?php
require_once 'core/cek_login.php';
if ($_SESSION['role'] != 'pelapor') {
    header("Location: index.php");
    exit();
}

require_once 'config/koneksi.php';

 $query = "SELECT * FROM pengaduan WHERE id_pelapor = ? ORDER BY tgl_pengaduan DESC";
 $stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
mysqli_stmt_execute($stmt);
 $hasil = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pengaduan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">SIPMAS</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pengaduan_saya.php">Pengaduan Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buat_pengaduan.php">Buat Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Daftar Pengaduan Saya</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($data = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($data['tgl_pengaduan'])); ?></td>
                    <td><?php echo $data['judul']; ?></td>
                    <td>
                        <?php
                        $badge_class = '';
                        switch($data['status']){
                            case 'menunggu': $badge_class = 'bg-warning text-dark'; break;
                            case 'proses': $badge_class = 'bg-info text-dark'; break;
                            case 'selesai': $badge_class = 'bg-success'; break;
                            case 'tolak': $badge_class = 'bg-danger'; break;
                        }
                        ?>
                        <span class="badge <?php echo $badge_class; ?>"><?php echo $data['status']; ?></span>
                    </td>
                    <td>
                        <a href="detail_pengaduan.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-info">Lihat Detail</a>
                        <a href="proses_hapus.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>