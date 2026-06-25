<?php
include '../includes/auth.php';
include '../config/database.php';
include '../includes/header.php';
?>

<style>
    .btn-coffee {
        background: linear-gradient(135deg, #6F4E37, #3E2723);
        border: none;
        color: white;
    }
    .btn-coffee:hover {
        background: linear-gradient(135deg, #5D4037, #2C1A0E);
        color: white;
    }
    .table thead th {
        background-color: #D7CCC8;
        color: #3E2723;
        font-weight: 600;
    }
</style>

<h2><i class="fas fa-file-alt" style="color: #6F4E37;"></i> Laporan Penjualan</h2>

<!-- Filter Laporan -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <label>Tipe Laporan</label>
                <select name="tipe" class="form-control" onchange="this.form.submit()">
                    <option value="harian" <?= ($_GET['tipe'] ?? 'harian') == 'harian' ? 'selected' : '' ?>>Harian</option>
                    <option value="bulanan" <?= ($_GET['tipe'] ?? '') == 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                    <option value="tahunan" <?= ($_GET['tipe'] ?? '') == 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Tanggal / Bulan / Tahun</label>
                <input type="<?= ($_GET['tipe'] ?? 'harian') == 'harian' ? 'date' : (($_GET['tipe'] ?? '') == 'bulanan' ? 'month' : 'number') ?>" 
                       name="periode" class="form-control" 
                       value="<?= $_GET['periode'] ?? date('Y-m-d') ?>"
                       <?= ($_GET['tipe'] ?? '') == 'tahunan' ? 'min="2020" max="2030"' : '' ?>>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-coffee w-100"><i class="fas fa-file"></i> Tampilkan</button>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="button" class="btn btn-coffee w-100" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
            </div>
        </form>
    </div>
</div>

<!-- Hasil Laporan -->
<div class="card">
    <div class="card-body">
        <?php
        $tipe = $_GET['tipe'] ?? 'harian';
        $periode = $_GET['periode'] ?? date('Y-m-d');
        
        if($tipe == 'harian') {
            $sql = "CALL sp_laporan_harian('$periode')";
        } elseif($tipe == 'bulanan') {
            $bulan = date('m', strtotime($periode));
            $tahun = date('Y', strtotime($periode));
            $sql = "CALL sp_laporan_bulanan($bulan, $tahun)";
        } else {
            $tahun = $periode;
            $sql = "SELECT MONTH(tanggal) as bulan, COUNT(*) as total_transaksi, SUM(total_harga) as total_penjualan 
                    FROM transaksi 
                    WHERE YEAR(tanggal) = $tahun AND status_pesanan = 'selesai'
                    GROUP BY MONTH(tanggal)
                    ORDER BY bulan";
        }
        
        // Cek jika stored procedure tidak ada, fallback ke query biasa
        $result = false;
        try {
            $result = $conn->query($sql);
        } catch (Exception $e) {
            // Jika error, gunakan query biasa
            if($tipe == 'harian') {
                $sql_fallback = "SELECT t.*, u.nama_user AS kasir 
                                FROM transaksi t 
                                JOIN users u ON t.id_user = u.id_user 
                                WHERE DATE(t.tanggal) = '$periode' 
                                ORDER BY t.tanggal DESC";
                $result = $conn->query($sql_fallback);
            } elseif($tipe == 'bulanan') {
                $bulan = date('m', strtotime($periode));
                $tahun = date('Y', strtotime($periode));
                $sql_fallback = "SELECT DAY(tanggal) as hari, COUNT(*) as total_transaksi, SUM(total_harga) as total_penjualan 
                                FROM transaksi 
                                WHERE MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun AND status_pesanan = 'selesai'
                                GROUP BY DAY(tanggal)
                                ORDER BY hari";
                $result = $conn->query($sql_fallback);
            }
        }
        ?>
        
        <h5 class="text-center mb-3">
            <?php if($tipe == 'harian'): ?>
                Laporan Harian - <?= date('d F Y', strtotime($periode)) ?>
            <?php elseif($tipe == 'bulanan'): ?>
                Laporan Bulanan - <?= date('F Y', strtotime($periode)) ?>
            <?php else: ?>
                Laporan Tahunan - <?= $periode ?>
            <?php endif; ?>
        </h5>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <?php if($tipe == 'harian'): ?>
                            <th>No Transaksi</th><th>Kasir</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Status</th>
                        <?php elseif($tipe == 'bulanan'): ?>
                            <th>Hari</th><th>Total Transaksi</th><th>Total Penjualan</th>
                        <?php else: ?>
                            <th>Bulan</th><th>Total Transaksi</th><th>Total Penjualan</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <?php if($tipe == 'harian'): ?>
                                <td><?= $row['no_transaksi'] ?? '-' ?></td>
                                <td><?= $row['kasir'] ?? '-' ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td><?= ucfirst($row['metode_pembayaran'] ?? '-') ?></td>
                                <td><?= ucfirst($row['status_pesanan'] ?? '-') ?></td>
                            <?php elseif($tipe == 'bulanan'): ?>
                                <td><?= $row['hari'] ?? '-' ?></td>
                                <td><?= $row['total_transaksi'] ?? 0 ?></td>
                                <td>Rp <?= number_format($row['total_penjualan'] ?? 0, 0, ',', '.') ?></td>
                            <?php else: ?>
                                <td><?= date('F', mktime(0,0,0,$row['bulan'] ?? 1,1)) ?></td>
                                <td><?= $row['total_transaksi'] ?? 0 ?></td>
                                <td>Rp <?= number_format($row['total_penjualan'] ?? 0, 0, ',', '.') ?></td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="10" class="text-center text-muted">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>