<?php

session_start();

require_once '../core/cek_login.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/koneksi.php';

 $pesan = '';
if (isset($_GET['pesan'])) {
    switch ($_GET['pesan']) {
        case 'sukses':
            $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Tanggapan berhasil dikirim.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            break;
        case 'hapus_berhasil':
            $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Laporan berhasil dihapus.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            break;
        case 'tambah_berhasil':
            $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Petugas berhasil ditambahkan.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            break;
        case 'update_berhasil':
            $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Data petugas berhasil diperbarui.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            break;
        case 'hapus_berhasil':
            $pesan = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Petugas berhasil dihapus.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            break;
    }
}

 $query_menunggu = "SELECT p.id, p.tgl_pengaduan, p.judul, u.nama_lengkap FROM pengaduan p JOIN users u ON p.id_pelapor = u.id WHERE p.status = 'menunggu' ORDER BY p.tgl_pengaduan DESC";
 $hasil_menunggu = mysqli_query($koneksi, $query_menunggu);

 $query_proses = "SELECT p.id, p.tgl_pengaduan, p.judul, u.nama_lengkap FROM pengaduan p JOIN users u ON p.id_pelapor = u.id WHERE p.status = 'proses' ORDER BY p.tgl_pengaduan DESC";
 $hasil_proses = mysqli_query($koneksi, $query_proses);

 $query_selesai = "SELECT p.id, p.tgl_pengaduan, p.judul, u.nama_lengkap FROM pengaduan p JOIN users u ON p.id_pelapor = u.id WHERE p.status = 'selesai' ORDER BY p.tgl_pengaduan DESC";
 $hasil_selesai = mysqli_query($koneksi, $query_selesai);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">SIPMAS - Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kelola_petugas.php">Kelola Petugas</a>
                    </li>
                </ul>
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
        <h2>Dashboard Admin</h2>
        
        <?php echo $pesan; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h4>Daftar Pengaduan Menunggu Proses</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelapor</th>
                                <th>Judul</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($hasil_menunggu) > 0): $no = 1; while ($data = mysqli_fetch_assoc($hasil_menunggu)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($data['tgl_pengaduan'])); ?></td>
                                <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($data['judul']); ?></td>
                                <td>
                                    <a href="tanggapi.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-primary" title="Tanggapi">Tanggapi</a>
                                    <a href="../proses_hapus.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');" title="Hapus">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" class="text-center">Tidak ada pengaduan menunggu proses.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h4>Daftar Pengaduan Sedang Diproses</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelapor</th>
                                <th>Judul</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($hasil_proses) > 0): $no = 1; while ($data = mysqli_fetch_assoc($hasil_proses)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($data['tgl_pengaduan'])); ?></td>
                                <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($data['judul']); ?></td>
                                <td>
                                    <a href="tanggapi.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-success" title="Selesaikan">Selesaikan</a>
                                    <a href="../proses_hapus.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');" title="Hapus">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" class="text-center">Tidak ada pengaduan yang sedang diproses.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Daftar Pengaduan Selesai</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelapor</th>
                                <th>Judul</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($hasil_selesai) > 0): $no = 1; while ($data = mysqli_fetch_assoc($hasil_selesai)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($data['tgl_pengaduan'])); ?></td>
                                <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($data['judul']); ?></td>
                                <td>
                                    <a href="tanggapi.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-info" title="Lihat Detail">Lihat Detail</a>
                                    <a href="../proses_hapus.php?id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');" title="Hapus">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" class="text-center">Tidak ada pengaduan yang selesai.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>