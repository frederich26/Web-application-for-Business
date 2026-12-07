<?php
// ==========================================
// 1. VARIABEL & TIPE DATA
// ==========================================
$namaToko = "ES DEGAN";   // String
$tahunBuka = 2025;              // Integer
$hargaSatuan = 15000.50;        // Double / Float
$isBuka = true;                 // Boolean
$catatan = null;                // NULL

// Array (menyimpan beberapa nilai sekaligus)
$varianTeh = ["Original", "Lemon", "Markisa", "Gula Aren"];

echo "=== INFO TOKO ===" . "<br>";
echo "Nama Toko: " . $namaToko . "<br>";
echo "Tahun Buka: " . $tahunBuka . "<br>";
echo "Harga Satuan: Rp" . number_format($hargaSatuan, 0, ',', '.') . "<br>";
echo "Status Buka: " . ($isBuka ? "Buka" : "Tutup") . "<br>";
echo "Catatan: " . ($catatan ?? "Tidak ada catatan") . "<br><br>";


// ==========================================
// 2. OPERATOR (ARITMATIKA, ASSIGNMENT, DLL.)
// ==========================================
$jumlahBeli = 3;
$subtotal = $hargaSatuan * $jumlahBeli; // Aritmatika (perkalian)
$diskon = 5000;
$subtotal -= $diskon;                   // Assignment operator (-=)

// Increment / Decrement
$antrean = 1;
$antrean++;                             // Jadi 2

// Comparison & Logical Operator
$cekSamaNilai = ($jumlahBeli == "3");   // true (nilai sama)
$cekIdentik = ($jumlahBeli === "3");  // false (int vs string)
$dapatPromo = ($jumlahBeli >= 3 && $isBuka); // true

echo "=== PERHITUNGAN & OPERATOR ===" . "<br>";
echo "Jumlah Beli: " . $jumlahBeli . "<br>";
echo "Total Setelah Diskon: Rp" . number_format($subtotal, 0, ',', '.') . "<br>";
echo "Nomor Antrean Berikutnya: " . $antrean . "<br>";
var_dump($cekSamaNilai, $cekIdentik, $dapatPromo);
echo "<br><br>";


// ==========================================
// 3. FUNCTION (FUNGSI & PARAMETER)
// ==========================================
// Fungsi dengan default parameter value (Snake Case & Camel Case)
function hitungTotalPesanan($harga, $jumlah = 1, $label = "Pesanan") {
    $total = $harga * $jumlah;
    return $label . " (" . $jumlah . " item) = Rp" . number_format($total, 0, ',', '.');
}

function tampilkanMenu($daftarMenu) {
    echo "=== DAFTAR VARIAN ===" . "<br>";
    foreach ($daftarMenu as $index => $menu) {
        $nomor = $index + 1;
        echo $nomor . ". " . $menu . "<br>";
    }
}

// Pemanggilan fungsi
tampilkanMenu($varianTeh);
echo "<br>";
echo hitungTotalPesanan($hargaSatuan, 2, "Paket Hemat") . "<br>";
echo hitungTotalPesanan($hargaSatuan); // memakai default jumlah = 1 dan label = "Pesanan"
?>