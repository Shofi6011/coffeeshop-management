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
</style>

<h2><i class="fas fa-list" style="color: #6F4E37;"></i> Manajemen Resep Menu</h2>

<!-- Tombol Tambah -->
<button type="button" class="btn btn-coffee mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
    <i class="fas fa-plus"></i> Tambah Resep
</button>

<!-- Alert -->
<?php if(isset($_GET['status'])): ?>
    <div class="alert alert-<?php echo $_GET['status'] == 'success' || $_GET['status'] == 'updated' || $_GET['status'] == 'deleted' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php 
        if($_GET['status'] == 'success') echo '✅ Resep berhasil ditambahkan!';
        elseif($_GET['status'] == 'updated') echo '✅ Resep berhasil diupdate!';
        elseif($_GET['status'] == 'deleted') echo '✅ Resep berhasil dihapus!';
        else echo '❌ Terjadi kesalahan!';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabel Resep -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Menu</th>
                    <th>Bahan Baku</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT r.*, m.nama_menu, b.nama_bahan, b.satuan 
                        FROM resep r
                        JOIN menu m ON r.id_menu = m.id_menu
                        JOIN bahan_baku b ON r.id_bahan = b.id_bahan
                        ORDER BY r.id_resep";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $row['id_resep'] ?></td>
                    <td><strong><?= $row['nama_menu'] ?></strong></td>
                    <td><?= $row['nama_bahan'] ?></td>
                    <td><?= $row['jumlah'] ?> <?= $row['satuan'] ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editResep(<?= $row['id_resep'] ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="hapusResep(<?= $row['id_resep'] ?>)">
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
            <form action="../actions/tambah_resep.php" method="POST">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Resep</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih Menu</label>
                        <select name="id_menu" class="form-control" required>
                            <option value="">-- Pilih Menu --</option>
                            <?php
                            $menu = $conn->query("SELECT * FROM menu ORDER BY nama_menu");
                            while($m = $menu->fetch_assoc()) {
                                echo "<option value='{$m['id_menu']}'>{$m['nama_menu']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Pilih Bahan Baku</label>
                        <select name="id_bahan" class="form-control" required>
                            <option value="">-- Pilih Bahan --</option>
                            <?php
                            $bahan = $conn->query("SELECT * FROM bahan_baku ORDER BY nama_bahan");
                            while($b = $bahan->fetch_assoc()) {
                                echo "<option value='{$b['id_bahan']}'>{$b['nama_bahan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" step="0.01" required>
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
            <form action="../actions/edit_resep.php" method="POST">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Resep</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_resep" id="edit_id">
                    <div class="mb-3">
                        <label>Menu</label>
                        <select name="id_menu" id="edit_menu" class="form-control" required>
                            <?php
                            $menu = $conn->query("SELECT * FROM menu ORDER BY nama_menu");
                            while($m = $menu->fetch_assoc()) {
                                echo "<option value='{$m['id_menu']}'>{$m['nama_menu']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Bahan Baku</label>
                        <select name="id_bahan" id="edit_bahan" class="form-control" required>
                            <?php
                            $bahan = $conn->query("SELECT * FROM bahan_baku ORDER BY nama_bahan");
                            while($b = $bahan->fetch_assoc()) {
                                echo "<option value='{$b['id_bahan']}'>{$b['nama_bahan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" id="edit_jumlah" class="form-control" step="0.01" required>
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
function editResep(id) {
    fetch(`../actions/get_resep.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id_resep;
            document.getElementById('edit_menu').value = data.id_menu;
            document.getElementById('edit_bahan').value = data.id_bahan;
            document.getElementById('edit_jumlah').value = data.jumlah;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
}

function hapusResep(id) {
    if(confirm('Yakin ingin menghapus resep ini?')) {
        window.location.href = `../actions/hapus_resep.php?id=${id}`;
    }
}
</script>

<?php include '../includes/footer.php'; ?>