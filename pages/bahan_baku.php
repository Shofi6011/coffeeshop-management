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
    .modal-coffee .modal-header {
        background: linear-gradient(135deg, #6F4E37, #3E2723);
        color: white;
    }
    .table thead th {
        background-color: #D7CCC8;
        color: #3E2723;
        font-weight: 600;
    }
    .stok-menipis {
        background-color: #FFF3CD !important;
    }
    .stok-habis {
        background-color: #F8D7DA !important;
    }
</style>

<h2><i class="fas fa-boxes" style="color: #6F4E37;"></i> Manajemen Bahan Baku</h2>

<!-- Tombol Tambah -->
<button type="button" class="btn btn-coffee mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
    <i class="fas fa-plus"></i> Tambah Bahan Baku
</button>

<!-- Alert -->
<?php if(isset($_GET['status'])): ?>
    <div class="alert alert-<?php echo $_GET['status'] == 'success' || $_GET['status'] == 'updated' || $_GET['status'] == 'deleted' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php 
        if($_GET['status'] == 'success') echo '✅ Data berhasil ditambahkan!';
        elseif($_GET['status'] == 'updated') echo '✅ Data berhasil diupdate!';
        elseif($_GET['status'] == 'deleted') echo '✅ Data berhasil dihapus!';
        else echo '❌ Terjadi kesalahan!';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabel Bahan Baku -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama Bahan</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Min Stok</th>
                    <th>Harga Beli</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM bahan_baku ORDER BY id_bahan";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()):
                    $status_class = '';
                    $status_text = 'Aman';
                    if($row['stok'] <= 0) {
                        $status_class = 'stok-habis';
                        $status_text = '⚠️ Habis';
                    } elseif($row['stok'] <= $row['stok_minimum']) {
                        $status_class = 'stok-menipis';
                        $status_text = '⚠️ Menipis';
                    }
                ?>
                <tr class="<?= $status_class ?>">
                    <td><?= $row['id_bahan'] ?></td>
                    <td><span class="badge bg-secondary"><?= $row['kode_bahan'] ?></span></td>
                    <td><?= $row['nama_bahan'] ?></td>
                    <td><strong><?= number_format($row['stok'], 0, ',', '.') ?></strong></td>
                    <td><?= $row['satuan'] ?></td>
                    <td><?= number_format($row['stok_minimum'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                    <td><span class="badge <?= $row['stok'] <= $row['stok_minimum'] ? 'bg-warning' : 'bg-success' ?>"><?= $status_text ?></span></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editBahan(<?= $row['id_bahan'] ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="hapusBahan(<?= $row['id_bahan'] ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============ MODAL TAMBAH ============ -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../actions/tambah_bahan.php" method="POST">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Bahan Baku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode Bahan</label>
                        <input type="text" name="kode_bahan" class="form-control" placeholder="Contoh: BB014" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="0" min="0">
                    </div>
                    <div class="mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="gram, ml, pcs, kg" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control" value="0" min="0">
                    </div>
                    <div class="mb-3">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ MODAL EDIT ============ -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../actions/edit_bahan.php" method="POST">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Bahan Baku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_bahan" id="edit_id">
                    <div class="mb-3">
                        <label>Kode Bahan</label>
                        <input type="text" name="kode_bahan" id="edit_kode" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Bahan</label>
                        <input type="text" name="nama_bahan" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" id="edit_stok" class="form-control" min="0">
                    </div>
                    <div class="mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" id="edit_satuan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok Minimum</label>
                        <input type="number" name="stok_minimum" id="edit_min" class="form-control" min="0">
                    </div>
                    <div class="mb-3">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" id="edit_harga" class="form-control" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-coffee">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editBahan(id) {
    fetch(`../actions/get_bahan.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id_bahan;
            document.getElementById('edit_kode').value = data.kode_bahan;
            document.getElementById('edit_nama').value = data.nama_bahan;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('edit_satuan').value = data.satuan;
            document.getElementById('edit_min').value = data.stok_minimum;
            document.getElementById('edit_harga').value = data.harga_beli;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
}

function hapusBahan(id) {
    if(confirm('Yakin ingin menghapus bahan baku ini?')) {
        window.location.href = `../actions/hapus_bahan.php?id=${id}`;
    }
}
</script>

<?php include '../includes/footer.php'; ?>