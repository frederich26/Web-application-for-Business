// assets/js/script.js

// === KONFIRMASI HAPUS ===
function konfirmasiHapus(id, token) {
  if (confirm('Yakin ingin menghapus data pengguna ini?\n' +
              'Data akan dipindahkan ke arsip dan Anda akan otomatis logout.')) {
    window.location.href = 'hapus.php?id=' + encodeURIComponent(id) +
                           '&token=' + encodeURIComponent(token);
  }
}

// === VALIDASI FORMAT EMAIL ===
function validEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

// === VALIDASI FORM EDIT (client-side, Latihan 3) ===
function validasiEdit() {
  const nama = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const alamat = document.getElementById('address').value.trim();
  const pass = document.getElementById('new_password');

  if (nama.length < 3 || nama.length > 100) {
    alert('Nama harus 3 - 100 karakter!');
    document.getElementById('name').focus();
    return false;
  }
  if (!validEmail(email)) {
    alert('Format email tidak valid!');
    document.getElementById('email').focus();
    return false;
  }
  if (alamat.length < 10) {
    alert('Alamat minimal 10 karakter!');
    document.getElementById('address').focus();
    return false;
  }
  if (pass && pass.value !== '' && pass.value.length < 6) {
    alert('Password baru minimal 6 karakter!');
    pass.focus();
    return false;
  }
  return true;
}

// === HIGHLIGHT BARIS TABEL SAAT HOVER ===
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('table tbody tr').forEach(function (row) {
    row.addEventListener('mouseenter', function () { this.style.backgroundColor = '#e8f4fd'; });
    row.addEventListener('mouseleave', function () { this.style.backgroundColor = ''; });
  });
});
