<?php 
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

// Ambil data terbaru dari DB agar foto yang baru diupdate langsung muncul
$id_user = $_SESSION['user']['id'];
$query_user = mysqli_query($kon, "SELECT * FROM users WHERE id = '$id_user'");
$user = mysqli_fetch_assoc($query_user);
$_SESSION['user'] = $user; // Update session dengan data terbaru

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Smart School App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root { --primary: #6366f1; --bg-body: #f8fafc; }
        body { background: var(--bg-body); font-family: 'Inter', sans-serif; padding-bottom: 80px; overflow-x: hidden; }
        
        /* Navbar Atas */
        .top-nav { background: white; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; }
        .avatar-small { width: 35px; height: 35px; border-radius: 50%; overflow: hidden; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.8rem; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .avatar-small img { width: 100%; height: 100%; object-fit: cover; }

        /* Bottom Navigation */
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: white; display: flex; justify-content: space-around; padding: 10px 0; box-shadow: 0 -2px 15px rgba(0,0,0,0.05); border-top: 1px solid #f1f5f9; z-index: 1000; }
        .nav-item-custom { text-align: center; color: #94a3b8; text-decoration: none; font-size: 0.7rem; transition: 0.3s; flex: 1; }
        .nav-item-custom i { font-size: 1.4rem; display: block; margin-bottom: 2px; }
        .nav-item-custom.active { color: var(--primary); font-weight: 600; }

        /* Global UI */
        .card { border: none; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .welcome-banner { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); border-radius: 20px; color: white; padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="top-nav d-flex justify-content-between align-items-center mb-3">
    <div class="fw-bold text-primary"><i class="bi bi-cpu-fill"></i> SMART APP</div>
    <div class="avatar-small">
        <?php 
        $foto_top = (empty($user['foto']) || $user['foto'] == 'default.jpg') 
                    ? "" 
                    : "uploads/".$user['foto'];
        
        if ($foto_top != "" && file_exists($foto_top)): ?>
            <img src="<?= $foto_top ?>" alt="User">
        <?php else: ?>
            <?= substr($user['nama'], 0, 1) ?>
        <?php endif; ?>
    </div>
</div>

<div class="container-fluid"> 
    <div class="main-content">
        <?php 
        // Logic Routing Halaman
        $file = 'pages/'.$page.'.php';
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='alert alert-danger'>Halaman tidak ditemukan!</div>";
        }
        ?>
    </div>
</div>

<div class="bottom-nav">
    <a href="?page=beranda" class="nav-item-custom <?= $page=='beranda'?'active':'' ?>">
        <i class="bi bi-house-door<?= $page=='beranda'?'-fill':'' ?>"></i>
        <span>Beranda</span>
    </a>
    <a href="?page=absensi" class="nav-item-custom <?= $page=='absensi'?'active':'' ?>">
        <i class="bi bi-camera<?= $page=='absensi'?'-fill':'' ?>"></i>
        <span>Absensi</span>
    </a>
    <a href="?page=profil" class="nav-item-custom <?= $page=='profil' || $page=='edit_profil' ?'active':'' ?>">
        <i class="bi bi-person<?= $page=='profil' || $page=='edit_profil' ?'-fill':'' ?>"></i>
        <span>Profil</span>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>