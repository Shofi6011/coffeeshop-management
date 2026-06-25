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
    .menu-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }
</style>

<h2><i class="fas fa-utensils" style="color: #6F4E37;"></i> Manajemen Menu</h2>

<!-- Tombol Tambah -->
<button type="button" class="btn btn-coffee mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
    <i class="fas fa-plus"></i> Tambah Menu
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

<!-- Tabel Menu -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM menu ORDER BY id_menu";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $row['id_menu'] ?></td>
                    <td>
                        <?php if($row['foto_menu']): ?>
                            <img src="../uploads/<?= $row['foto_menu'] ?>" class="menu-img">
                        <?php else: ?>
                            <i class="fas fa-coffee fa-2x" style="color:#6F4E37;"></i>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['nama_menu'] ?></td>
                    <td><span class="badge bg-secondary"><?= $row['kategori'] ?? '-' ?></span></td>
                    <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                    <td>
                        <span class="badge <?= $row['status_tersedia'] == 'tersedia' ? 'bg-success' : 'bg-danger' ?>">
                            <?= $row['status_tersedia'] ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editMenu(<?= $row['id_menu'] ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="hapusMenu(<?= $row['id_menu'] ?>)">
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
            <form action="../actions/tambah_menu.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan">Makanan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Foto Menu</label>
                        <input type="file" name="foto_menu" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status_tersedia" class="form-control">
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Habis</option>
                        </select>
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
            <form action="../actions/edit_menu.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_menu" id="edit_id">
                    <div class="mb-3">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori" id="edit_kategori" class="form-control">
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan">Makanan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" id="edit_harga" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Foto Menu (kosongkan jika tidak diubah)</label>
                        <input type="file" name="foto_menu" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status_tersedia" id="edit_status" class="form-control">
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Habis</option>
                        </select>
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
function editMenu(id) {
    fetch(`../actions/get_menu.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id_menu;
            document.getElementById('edit_nama').value = data.nama_menu;
            document.getElementById('edit_kategori').value = data.kategori || 'Minuman';
            document.getElementById('edit_harga').value = data.harga_jual;
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            document.getElementById('edit_status').value = data.status_tersedia || 'tersedia';
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
}

function hapusMenu(id) {
    if(confirm('Yakin ingin menghapus menu ini?')) {
        window.location.href = `../actions/hapus_menu.php?id=${id}`;
    }
}
</script>

<?php include '../includes/footer.php'; ?>