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

<h2><i class="fas fa-users-cog" style="color: #6F4E37;"></i> Manajemen User</h2>

<!-- Tombol Tambah -->
<button type="button" class="btn btn-coffee mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
    <i class="fas fa-plus"></i> Tambah User
</button>

<!-- Alert -->
<?php if(isset($_GET['status'])): ?>
    <div class="alert alert-<?php echo $_GET['status'] == 'success' || $_GET['status'] == 'updated' || $_GET['status'] == 'deleted' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php 
        if($_GET['status'] == 'success') echo '✅ User berhasil ditambahkan!';
        elseif($_GET['status'] == 'updated') echo '✅ User berhasil diupdate!';
        elseif($_GET['status'] == 'deleted') echo '✅ User berhasil dihapus!';
        else echo '❌ Terjadi kesalahan!';
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabel User -->
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM users ORDER BY id_user";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $row['id_user'] ?></td>
                    <td><strong><?= $row['username'] ?></strong></td>
                    <td><?= $row['nama_user'] ?></td>
                    <td><span class="badge bg-<?= $row['role'] == 'owner' ? 'success' : ($row['role'] == 'kasir' ? 'warning' : 'info') ?>"><?= ucfirst($row['role']) ?></span></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editUser(<?= $row['id_user'] ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php if($row['id_user'] != $_SESSION['id_user']): ?>
                        <button class="btn btn-danger btn-sm" onclick="hapusUser(<?= $row['id_user'] ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                        <?php endif; ?>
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
            <form action="../actions/tambah_user.php" method="POST">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama User</label>
                        <input type="text" name="nama_user" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="kasir">Kasir</option>
                            <option value="barista">Barista</option>
                            <option value="owner">Owner</option>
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
            <form action="../actions/edit_user.php" method="POST">
                <div class="modal-header modal-coffee">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_user" id="edit_id">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password (kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Nama User</label>
                        <input type="text" name="nama_user" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" id="edit_role" class="form-control" required>
                            <option value="kasir">Kasir</option>
                            <option value="barista">Barista</option>
                            <option value="owner">Owner</option>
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
function editUser(id) {
    fetch(`../actions/get_user.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id_user;
            document.getElementById('edit_username').value = data.username;
            document.getElementById('edit_nama').value = data.nama_user;
            document.getElementById('edit_role').value = data.role;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
}

function hapusUser(id) {
    if(confirm('Yakin ingin menghapus user ini?')) {
        window.location.href = `../actions/hapus_user.php?id=${id}`;
    }
}
</script>

<?php include '../includes/footer.php'; ?>