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
    .badge-menunggu { background: #FFF3CD; color: #856404; }
    .badge-diproses { background: #D1ECF1; color: #0C5460; }
    .badge-selesai { background: #D4EDDA; color: #155724; }
</style>

<h2><i class="fas fa-clipboard-list" style="color: #6F4E37;"></i> Daftar Pesanan</h2>

<!-- Alert -->
<?php if(isset($_GET['status'])): ?>
    <div class="alert alert-<?php echo $_GET['status'] == 'updated' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php 
        if($_GET['status'] == 'updated') echo '✅ Status pesanan berhasil diupdate!';
        else echo '❌ Terjadi kesalahan!';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabel Pesanan -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>No Transaksi</th>
                    <th>Kasir</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Detail Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT t.*, u.nama_user 
                        FROM transaksi t
                        JOIN users u ON t.id_user = u.id_user
                        ORDER BY t.tanggal DESC";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()):
                    $badge_class = 'badge-' . $row['status_pesanan'];
                ?>
                <tr>
                    <td><strong><?= $row['no_transaksi'] ?></strong></td>
                    <td><?= $row['nama_user'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge <?= $badge_class ?>"><?= ucfirst($row['status_pesanan']) ?></span></td>
                    <td>
                        <button class="btn btn-info btn-sm" onclick="detailPesanan(<?= $row['id_transaksi'] ?>)">
                            <i class="fas fa-eye"></i> Lihat Menu
                        </button>
                    </td>
                    <td>
                        <?php if($row['status_pesanan'] != 'selesai'): ?>
                        <form method="POST" action="../actions/update_status_pesanan.php" style="display:inline;">
                            <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
                            <select name="status_pesanan" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                <option value="menunggu" <?= $row['status_pesanan'] == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="diproses" <?= $row['status_pesanan'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="selesai" <?= $row['status_pesanan'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </form>
                        <?php else: ?>
                        <span class="text-muted">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Pesanan -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #6F4E37, #3E2723); color: white;">
                <h5 class="modal-title"><i class="fas fa-receipt"></i> Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailBody">
                <p class="text-center text-muted">Loading...</p>
            </div>
        </div>
    </div>
</div>

<script>
function detailPesanan(id) {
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