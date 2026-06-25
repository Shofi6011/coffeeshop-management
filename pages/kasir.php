<?php
include '../includes/auth.php';

// Hanya kasir yang boleh akses
if ($_SESSION['role'] != 'kasir') {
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
    .btn-coffee:hover {
        background: linear-gradient(135deg, #5D4037, #2C1A0E);
        color: white;
    }
    .menu-card {
        cursor: pointer;
        transition: transform 0.2s;
        border: 2px solid #e0e0e0;
    }
    .menu-card:hover {
        transform: scale(1.02);
        border-color: #6F4E37;
        box-shadow: 0 4px 8px rgba(111, 78, 55, 0.2);
    }
    .menu-card .card-body i {
        color: #6F4E37 !important;
    }
    .cart-item {
        border-bottom: 1px solid #eee;
        padding: 8px 0;
    }
    .cart-item:last-child { border-bottom: none; }
    .table thead th {
        background-color: #D7CCC8;
        color: #3E2723;
        font-weight: 600;
    }
</style>

<h2><i class="fas fa-cash-register" style="color: #6F4E37;"></i> Kasir / POS</h2>

<div class="row">
    <!-- Kolom Kiri: Pilih Menu -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white">
                <h5><i class="fas fa-list" style="color:#6F4E37;"></i> Pilih Menu</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $sql = "SELECT * FROM menu WHERE status_tersedia = 'tersedia' ORDER BY kategori, nama_menu";
                    $result = $conn->query($sql);
                    if($result->num_rows == 0): ?>
                        <div class="col-12 text-center text-muted py-4">
                            <i class="fas fa-exclamation-circle fa-3x mb-3" style="color:#6F4E37;"></i>
                            <p>Belum ada menu tersedia</p>
                        </div>
                    <?php else:
                    while($row = $result->fetch_assoc()):
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="card menu-card h-100" onclick="tambahKeKeranjang(<?= $row['id_menu'] ?>, '<?= $row['nama_menu'] ?>', <?= $row['harga_jual'] ?>)">
                            <div class="card-body text-center">
                                <i class="fas fa-coffee" style="font-size: 2rem; color: #6F4E37;"></i>
                                <h6 class="mt-2"><?= $row['nama_menu'] ?></h6>
                                <p class="text-muted small"><?= $row['kategori'] ?? '-' ?></p>
                                <p class="fw-bold">Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white">
                <h5><i class="fas fa-shopping-basket" style="color:#6F4E37;"></i> Keranjang</h5>
            </div>
            <div class="card-body">
                <form action="../actions/simpan_transaksi.php" method="POST" id="formTransaksi">
                    <!-- Metode Pembayaran -->
                    <div class="mb-3">
                        <label>Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-control" required>
                            <option value="tunai">Tunai</option>
                            <option value="qris">QRIS</option>
                            <option value="debit">Debit</option>
                        </select>
                    </div>

                    <!-- Daftar Item -->
                    <div id="cartItems" class="mb-3" style="min-height: 100px;">
                        <p class="text-muted text-center">Belum ada item</p>
                    </div>

                    <!-- Total -->
                    <div class="border-top pt-2">
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong id="totalHarga" style="color:#6F4E37;">Rp 0</strong>
                        </div>
                    </div>

                    <input type="hidden" name="items" id="itemsInput">
                    <input type="hidden" name="total" id="totalInput">

                    <button type="submit" class="btn btn-coffee w-100 mt-3" id="btnSimpan" disabled>
                        <i class="fas fa-check"></i> Proses Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];
let total = 0;

function tambahKeKeranjang(id, nama, harga) {
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ id, nama, harga, qty: 1 });
    }
    updateCart();
}

function updateCart() {
    const container = document.getElementById('cartItems');
    const totalElement = document.getElementById('totalHarga');
    const btnSimpan = document.getElementById('btnSimpan');

    if (cart.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">Belum ada item</p>';
        totalElement.textContent = 'Rp 0';
        btnSimpan.disabled = true;
        return;
    }

    let html = '';
    total = 0;
    cart.forEach((item, index) => {
        const subtotal = item.harga * item.qty;
        total += subtotal;
        html += `
            <div class="cart-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>${item.nama}</strong>
                    <div class="text-muted small">Rp ${item.harga.toLocaleString('id-ID')} x ${item.qty}</div>
                </div>
                <div>
                    <span class="fw-bold me-2" style="color:#6F4E37;">Rp ${subtotal.toLocaleString('id-ID')}</span>
                    <button class="btn btn-sm btn-danger" onclick="hapusItem(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    totalElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    btnSimpan.disabled = false;

    document.getElementById('itemsInput').value = JSON.stringify(cart);
    document.getElementById('totalInput').value = total;
}

function hapusItem(index) {
    cart.splice(index, 1);
    updateCart();
}
</script>

<?php include '../includes/footer.php'; ?>