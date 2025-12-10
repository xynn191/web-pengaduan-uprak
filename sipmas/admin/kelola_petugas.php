<?php
session_start();

require_once '../core/cek_login.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/koneksi.php';

 $petugas = [
    'id' => '',
    'nama_lengkap' => '',
    'username' => '',
    'password' => ''
];
 $edit_mode = false;

if (isset($_GET['id_edit'])) {
    $edit_mode = true;
    $id_edit = $_GET['id_edit'];

    $query = "SELECT id, nama_lengkap, username FROM users WHERE id = ? AND role = 'petugas'";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_edit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $petugas = mysqli_fetch_assoc($result);
    } else {
        header("Location: kelola_petugas.php");
        exit();
    }
}
 $query_petugas = "SELECT id, nama_lengkap, username FROM users WHERE role = 'petugas' ORDER BY nama_lengkap ASC";
 $hasil_petugas = mysqli_query($koneksi, $query_petugas);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Petugas - SIPMAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">SIPMAS - Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="kelola_petugas.php">Kelola Petugas</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Welcome, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manajemen Data Petugas</h2>

        <div class="card mb-4">
            <div class="card-header">
                <h4><?php echo $edit_mode ? 'Edit' : 'Tambah'; ?> Petugas</h4>
            </div>
            <div class="card-body">
                <form action="proses_petugas.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $petugas['id']; ?>">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($petugas['nama_lengkap']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($petugas['username']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="password" class="form-label">Password <?php echo $edit_mode ? '(Kosongkan jika tidak diubah)' : ''; ?></label>
                            <input type="password" class="form-control" id="password" name="password" <?php echo !$edit_mode ? 'required' : ''; ?>>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" name="aksi" value="<?php echo $edit_mode ? 'update' : 'tambah'; ?>">
                        <?php echo $edit_mode ? 'Update' : 'Tambah'; ?>
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="kelola_petugas.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Daftar Petugas</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($hasil_petugas) > 0):
                                while ($data = mysqli_fetch_assoc($hasil_petugas)):
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($data['username']); ?></td>
                                <td>
                                    <a href="kelola_petugas.php?id_edit=<?php echo $data['id']; ?>" class="btn btn-sm btn-warning" title="Edit">Edit</a>
                                    <a href="proses_petugas.php?aksi=hapus&id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus petugas ini?');" title="Hapus">Hapus</a>
                                </td>
                            </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data petugas.</td>
                            </tr>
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