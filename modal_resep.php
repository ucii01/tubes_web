<?php
// File: modal_resep.php
include 'koneksi.php'; 

// Ambil semua resep yang tersedia
$sql = "SELECT id, nama FROM resep ORDER BY nama ASC";
$result = mysqli_query($koneksi, $sql);

// Buat dropdown selection
echo "<select id='select-resep' name='resep_id' required style='width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;'>";
echo "<option value=''>--- Pilih Resep ---</option>";

while($row = mysqli_fetch_assoc($result)) {
    echo "<option value='{$row['id']}'>" . htmlspecialchars($row['nama']) . "</option>";
}
echo "</select>";

mysqli_close($koneksi);
?>