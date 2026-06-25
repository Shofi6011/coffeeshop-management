<?php
include '../includes/auth.php';
include '../config/database.php';
include '../includes/header.php';
?>

<style>
    .stat-card {
        border-radius: 15px;
        padding: 20px;
        color: white;
        transition: transform 0.3s;
        border: none;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-card .icon { font-size: 2.5rem; opacity: 0.8; }
    .stat-card h2 { font-weight: 700; margin: 5px 0 0 0; }
    .stat-card p { margin: 0; opacity: 0.9; }
    .bg-coffee { background: linear-gradient(135deg, #6F4E37, #3E2723); }
    .bg-coffee-light { background: linear-gradient(135deg, #8D6E63, #6F4E37); }
    .bg-coffee-cream { background: linear-gradient(135deg, #D7CCC8, #BCAAA4); color: #3E2723; }
    .bg-coffee-gold { background: linear-gradient(135deg, #C8A97E, #A8895C); }
    .card-modern {
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .card-modern .card-header {
        background: white;
        border-radius: 15px 15px 0 0 !important;
        border-bottom: 2px solid #f0f0f0;
        font-weight: 600;
    }
    .chart-container {
        position: relative;
        height: 250px;
        margin-top: 10px;
    }
</style>

<h2 class="mb-4"><i class="fas fa-chart-bar" style="color: #6F4E37;"></i> Dashboard Coffee Shop</h2>

<?php
// Ambil data untuk semua role
$result = $conn->query("SELECT COUNT(*) as total FROM menu");
$totalMenu = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT COUNT(*) as total FROM bahan_baku");
$totalBahan = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal) = CURDATE()");
$transaksiHariIni = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT SUM(total_harga) as total FROM transaksi WHERE DATE(tanggal) = CURDATE() AND status_pesanan = 'selesai'");
$penjualanHariIni = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT SUM(total_harga) as total FROM transaksi WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE()) AND status_pesanan = 'selesai'");
$penjualanBulanIni = $result->fetch_assoc()['total'] ?? 0;

// Menu Terlaris
$sql = "SELECT * FROM view_menu_terlaris LIMIT 5";
$result = $conn->query($sql);
$menuTerlaris = [];
while($row = $result->fetch_assoc()) {
    $menuTerlaris[] = $row;
}

// Stok Menipis
$sql = "SELECT * FROM bahan_baku WHERE stok <= stok_minimum";
$result = $conn->query($sql);
$stokMenipis = [];
while($row = $result->fetch_assoc()) {
    $stokMenipis[] = $row;
}
?>

<!-- STATISTIK -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-coffee">
            <div class="d-flex justify-content-between">
                <div><p>Total Penjualan Hari Ini</p><h2>Rp <?= number_format($penjualanHariIni, 0, ',', '.') ?></h2></div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-coffee-light">
            <div class="d-flex justify-content-between">
                <div><p>Penjualan Bulan Ini</p><h2>Rp <?= number_format($penjualanBulanIni, 0, ',', '.') ?></h2></div>
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-coffee-gold">
            <div class="d-flex justify-content-between">
                <div><p>Transaksi Hari Ini</p><h2><?= $transaksiHariIni ?></h2></div>
                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-coffee-cream">
            <div class="d-flex justify-content-between">
                <div><p>Total Menu</p><h2><?= $totalMenu ?></h2></div>
                <div class="icon"><i class="fas fa-utensils"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- MENU TERLARIS & STOK MENIPIS -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card card-modern">
            <div class="card-header"><i class="fas fa-trophy" style="color:#6F4E37;"></i> Menu Terlaris</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead><tr><th>Menu</th><th>Terjual</th><th>Pendapatan</th></tr></thead>
                    <tbody>
                        <?php foreach($menuTerlaris as $m): ?>
                        <tr>
                            <td><?= $m['nama_menu'] ?></td>
                            <td><?= $m['total_terjual'] ?></td>
                            <td>Rp <?= number_format($m['total_pendapatan'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($menuTerlaris)): ?>
                        <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- GRAFIK MENU TERLARIS -->
                <?php if(!empty($menuTerlaris)): ?>
                <div class="chart-container mt-3">
                    <canvas id="menuTerlarisChart"></canvas>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-modern">
            <div class="card-header"><i class="fas fa-exclamation-triangle" style="color:#E91E63;"></i> Stok Menipis</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead><tr><th>Bahan</th><th>Stok</th><th>Satuan</th></tr></thead>
                    <tbody>
                        <?php foreach($stokMenipis as $s): ?>
                        <tr class="table-warning">
                            <td><?= $s['nama_bahan'] ?></td>
                            <td><?= $s['stok'] ?></td>
                            <td><?= $s['satuan'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($stokMenipis)): ?>
                        <tr><td colspan="3" class="text-center text-muted">Semua stok aman ✅</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if(!empty($menuTerlaris)): ?>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('menuTerlarisChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($menuTerlaris, 'nama_menu')) ?>,
            datasets: [{
                label: 'Jumlah Terjual',
                data: <?= json_encode(array_column($menuTerlaris, 'total_terjual')) ?>,
                backgroundColor: ['#6F4E37', '#8D6E63', '#A67B5B', '#C8956C', '#D7CCC8'],
                borderColor: '#6F4E37',
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { size: 10 }
                    }
                },
                x: {
                    ticks: {
                        font: { size: 10 }
                    }
                }
            }
        }
    });
});
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>