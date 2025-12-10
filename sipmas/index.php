<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .jumbotron { background-color: #007bff; color: white; padding: 2rem 1rem; border-radius: .3rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">SIPMAS</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <?php if(isset($_SESSION['login'])){ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Welcome, <?php echo $_SESSION['nama_lengkap']; ?></a>
                        </li>
                        <?php if($_SESSION['role'] == 'pelapor'){ ?>
                            <li class="nav-item">
                                <a class="nav-link" href="pengaduan_saya.php">Pengaduan Saya</a>
                            </li>
                        <?php } ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Daftar</a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="jumbotron text-center">
            <h1 class="display-4">Selamat Datang di SIPMAS</h1>
            <p class="lead">Sistem Informasi Pengaduan Masyarakat</p>
            <hr class="my-4">
            <p>Sampaikan aspirasi dan pengaduan Anda secara online untuk penanganan yang lebih cepat dan tepat.</p>
            <?php if(!isset($_SESSION['login'])){ ?>
                <a class="btn btn-light btn-lg" href="register.php" role="button">Daftar Sekarang</a>
            <?php } ?>
        </div>
    </div>
</body>
</html>