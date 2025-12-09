<?php
// Wajib menyertakan koneksi database
include 'koneksi.php'; 

// 1. Atur Header: Memberitahu browser bahwa responsnya adalah data JSON
header('Content-Type: application/json');

// 2. Query untuk mengambil semua data resep dari database
$sql = "SELECT id, nama, kategori, bahan, langkah FROM resep ORDER BY nama ASC";
$result = mysqli_query($koneksi, $sql);

$resep_array = [];

// 3. Loop hasil query dan masukkan ke dalam array PHP
if ($result && mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $resep_array[] = [
            'id' => $row['id'],
            'nama' => $row['nama'],
            'kategori' => $row['kategori'],
            'bahan' => $row['bahan'],
            'langkah' => $row['langkah']
        ];
    }
}

// 4. Konversi Array PHP menjadi string JSON dan kirim sebagai respons
echo json_encode(['data' => $resep_array, 'total_resep' => count($resep_array)]);

mysqli_close($koneksi);
?>