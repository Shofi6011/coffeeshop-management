<?php
include '../includes/auth.php';

// Owner dan Kasir boleh lihat transaksi
if ($_SESSION['role'] != 'owner' && $_SESSION['role'] != 'kasir') {
    header("Location: dashboard.php?error=akses_ditolak");
    exit;
}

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
</style>

<h2><i class="fas fa-history" style="color: #6F4E37;"></i> Riwayat Transaksi</h2>

<!-- Filter Tanggal -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <label>Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= $_GET['dari'] ?? date('Y-m-01') ?>">
            </div>
            <div class="col-md-4">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= $_GET['sampai'] ?? date('Y-m-d') ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-coffee w-100"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Transaksi -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>No Transaksi</th>
                    <th>Kasir</th>
                    <th>Tanggal</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $dari = $_GET['dari'] ?? date('Y-m-01');
                $sampai = $_GET['sampai'] ?? date('Y-m-d');
                
                $sql = "SELECT * FROM view_laporan_penjualan 
                        WHERE DATE(tanggal) BETWEEN ? AND ?
                        ORDER BY tanggal DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $dari, $sampai);
                $stmt->execute();
                $result = $stmt->get_result();
                
                while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><strong><?= $row['no_transaksi'] ?></strong></td>
                    <td><?= $row['kasir'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['jumlah_item'] ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><?= ucfirst($row['metode_pembayaran']) ?></td>
                    <td><span class="badge bg-<?= $row['status_pesanan'] == 'selesai' ? 'success' : 'warning' ?>"><?= ucfirst($row['status_pesanan']) ?></span></td>
                    <td>
                        <button class="btn btn-info btn-sm" onclick="detailTransaksi(<?= $row['id_transaksi'] ?>)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #6F4E37, #3E2723); color: white;">
                <h5 class="modal-title"><i class="fas fa-receipt"></i> Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailBody">
                <p class="text-center text-muted">Loading...</p>
            </div>
        </div>
    </div>
</div>

<script>
function detailTransaksi(id) {
    document.getElementById('detailBody').innerHTML = '<p class="text-center text-muted">Loading...</p>';
    fetch(`../actions/get_detail_transaksi.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            let html = '<table class="table table-sm"><thead><tr><th>Menu</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>';
            data.forEach(item => {
                html += `<tr><td>${item.nama_menu}</td><td>${item.jumlah}</td><td>Rp ${item.harga_satuan}</td><td>Rp ${item.subtotal}</td></tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('detailBody').innerHTML = html;
            new bootstrap.Modal(document.getElementById('detailModal')).show();
        });
}
</script>

<?php include '../includes/footer.php'; ?>