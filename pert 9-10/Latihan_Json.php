<?php
// 3. Array asosiatif PHP berisi 2 buku diubah menjadi JSON
$daftarBuku = [
    [
        "judul" => "Pemrograman Web Dasar",
        "penulis" => "Budi Santoso",
        "tahun" => 2024,
        "tersedia" => true
    ],
    [
        "judul" => "Belajar REST API PHP",
        "penulis" => "Andi Wijaya",
        "tahun" => 2025,
        "tersedia" => false
    ]
];

$jsonBuku = json_encode($daftarBuku);
echo "Hasil Encode: " . $jsonBuku . "\n\n";

// 4. Decode JSON tersebut lalu tampilkan kedua judul bukunya
$dataBuku = json_decode($jsonBuku, true);

foreach ($dataBuku as $buku) {
    echo "Judul Buku: " . $buku["judul"] . "\n";
}
?>
