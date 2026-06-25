<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #6F4E37, #3E2723);">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-coffee"></i> CoffeeShop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if(isset($_SESSION['role'])): ?>

                    <!-- DASHBOARD - SEMUA ROLE -->
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
                    </li>

                    <!-- PESANAN - SEMUA ROLE -->
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/pesanan.php"><i class="fas fa-clipboard-list"></i> Pesanan</a>
                    </li>

                    <!-- OWNER ONLY -->
                    <?php if($_SESSION['role'] == 'owner'): ?>
                        <li class="nav-item"><a class="nav-link" href="../pages/users.php"><i class="fas fa-users-cog"></i> User</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/transaksi.php"><i class="fas fa-history"></i> Transaksi</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/monitoring_stok.php"><i class="fas fa-exclamation-triangle"></i> Monitoring Stok</a></li>
                    <?php endif; ?>

                    <!-- KASIR ONLY: KASIR → MENU → TRANSAKSI (PESANAN SUDAH DI ATAS) -->
                    <?php if($_SESSION['role'] == 'kasir'): ?>
                        <li class="nav-item"><a class="nav-link" href="../pages/kasir.php"><i class="fas fa-cash-register"></i> Kasir</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/menu.php"><i class="fas fa-utensils"></i> Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/transaksi.php"><i class="fas fa-history"></i> Transaksi</a></li>
                    <?php endif; ?>

                    <!-- BARISTA ONLY -->
                    <?php if($_SESSION['role'] == 'barista'): ?>
                        <li class="nav-item"><a class="nav-link" href="../pages/bahan_baku.php"><i class="fas fa-boxes"></i> Bahan Baku</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/resep.php"><i class="fas fa-list"></i> Resep</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/monitoring_stok.php"><i class="fas fa-exclamation-triangle"></i> Monitoring Stok</a></li>
                    <?php endif; ?>

                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?= $_SESSION['nama_user'] ?? 'User' ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> <?= $_SESSION['username'] ?? '' ?></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../pages/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-4">