// 1. FUNGSI KONFIRMASI HAPUS
function confirmDelete(message) {
    return confirm(message || 'Yakin ingin menghapus data ini?');
}

// 2. FUNGSI FORMAT RUPIAH
function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}

// 3. AUTO CLOSE ALERT (notifikasi hilang sendiri setelah 3 detik)
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.classList.remove('show');
            alert.style.display = 'none';
        });
    }, 3000);
});

// 4. FUNGSI UNTUK LOADING SPINNER (opsional)
function showLoading(buttonId) {
    var btn = document.getElementById(buttonId);
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    }
}

function hideLoading(buttonId, originalText) {
    var btn = document.getElementById(buttonId);
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

// 5. VALIDASI FORM (contoh)
function validateForm(formId) {
    var form = document.getElementById(formId);
    var inputs = form.querySelectorAll('input[required], select[required]');
    var valid = true;
    
    inputs.forEach(function(input) {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            valid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return valid;
}