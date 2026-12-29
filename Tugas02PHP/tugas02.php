<?php
    // 1. Deklarasi variabel
    $namaProduk = "Kopi Robusta";
    $hargaSatuan = 20000;
    $jumlahBeli = 3;
    $diskonPersen = 0.1;
    $tersedia = true;
    $varianRasa = ["Original", "Cokelat", "Vanilla"];

    // 2. Perhitungan
    $subtotal = $hargaSatuan * $jumlahBeli;
    $potongan = $subtotal * $diskonPersen;
    $totalBayar = $subtotal - $potongan;

    // 3. Ringkasan transaksi
    echo "<h3>Ringkasan Transaksi</h3>";
    echo "Nama Produk: $namaProduk<br>";
    echo "Harga Satuan: Rp" . number_format($hargaSatuan, 0, ',', '.') . "<br>";
    echo "Jumlah Beli: $jumlahBeli<br>";
    echo "Subtotal: Rp" . number_format($subtotal, 0, ',', '.') . "<br>";
    echo "Diskon: " . number_format($diskonPersen * 100, 0, ',', '.') . "%<br>";
    echo "Potongan: Rp" . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar: Rp" . number_format($totalBayar, 0, ',', '.') . "<br>";
    echo "Tersedia: " . ($tersedia ? "Ya" : "Tidak") . "<br>";
    echo "Varian Rasa: " . implode(", ", $varianRasa) . "<br>";

    echo "<h3>Bukti Inspeksi Tipe Data</h3>";
    echo "<pre>";
    var_dump($namaProduk, $hargaSatuan, $jumlahBeli, $diskonPersen, $tersedia, $varianRasa, $subtotal, $potongan, $totalBayar);
    echo "</pre>";
?>
