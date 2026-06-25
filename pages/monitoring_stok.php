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
    .table thead th {
        background-color: #D7CCC8;
        color: #3E2723;
        font-weight: 600;
    }
    .stok-kritis {
        background-color: #F8D7DA !important;
    }
    .stok-menipis {
        background-color: #FFF3CD !important;
    }
    .stok-aman {
        background-color: #D4EDDA !important;
    }
</style>

<h2><i class="fas fa-exclamation-triangle" style="color: #6F4E37;"></i> Monitoring Stok</h2>

<!-- Ringkasan -->
<?php
$total = $conn->query("SELECT COUNT(*) as total FROM bahan_baku")->fetch_assoc()['total'];
$kritis = $conn->query("SELECT COUNT(*) as total FROM bahan_baku WHERE stok <= 0")->fetch_assoc()['total'];
$menipis = $conn->query("SELECT COUNT(*) as total FROM bahan_baku WHERE stok > 0 AND stok <= stok_minimum")->fetch_assoc()['total'];
$aman = $total - $kritis - $menipis;
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h5>⚠️ Stok Habis</h5>
                <h2><?= $kritis ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h5>⚠️ Stok Menipis</h5>
                <h2><?= $menipis ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h5>✅ Stok Aman</h5>
                <h2><?= $aman ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body text-center">
                <h5>📦 Total Bahan</h5>
                <h2><?= $total ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Stok -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Bahan</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Min Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM bahan_baku ORDER BY stok ASC";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()):
                    $status_class = 'stok-aman';
                    $status_text = '✅ Aman';
                    if($row['stok'] <= 0) {
                        $status_class = 'stok-kritis';
                        $status_text = '❌ Habis!';
                    } elseif($row['stok'] <= $row['stok_minimum']) {
                        $status_class = 'stok-menipis';
                        $status_text = '⚠️ Menipis';
                    }
                ?>
                <tr class="<?= $status_class ?>">
                    <td><span class="badge bg-secondary"><?= $row['kode_bahan'] ?></span></td>
                    <td><strong><?= $row['nama_bahan'] ?></strong></td>
                    <td><strong><?= number_format($row['stok'], 0, ',', '.') ?></strong></td>
                    <td><?= $row['satuan'] ?></td>
                    <td><?= number_format($row['stok_minimum'], 0, ',', '.') ?></td>
                    <td><span class="badge <?= $row['stok'] <= 0 ? 'bg-danger' : ($row['stok'] <= $row['stok_minimum'] ? 'bg-warning' : 'bg-success') ?>"><?= $status_text ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>