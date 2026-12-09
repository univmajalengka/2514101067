
<?php

// Fungsi untuk menghitung diskon
function hitungDiskon($totalBelanja) {
    $diskon = 0;

    if ($totalBelanja >= 100000) {
        $diskon = 0.1 * $totalBelanja;
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;
    }

    return $diskon;
}

// Contoh total belanja
$totalBelanja = 120000;

// Memanggil fungsi
$diskon = hitungDiskon($totalBelanja);

// Menghitung total pembayaran
$totalBayar = $totalBelanja - $diskon;

// Menampilkan hasil
echo "Total Belanja: Rp. " . $totalBelanja . "<br>";
echo "Diskon: Rp. " . $diskon . "<br>";
echo "Total yang Harus Dibayar: Rp. " . $totalBayar;

?>
