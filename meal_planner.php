<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Mendapatkan tanggal mulai minggu ini (contoh: Hari Senin)
$start_date = date('Y-m-d', strtotime('monday this week'));
$meal_plan = [];

// Query untuk mengambil semua rencana makanan untuk 7 hari ke depan
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime($start_date . " +$i days"));
    $sql = "SELECT p.id, r.nama, p.waktu_makan 
            FROM meal_plan p 
            JOIN resep r ON p.resep_id = r.id 
            WHERE p.tanggal = '$date' AND p.user_id = 1 
            ORDER BY FIELD(p.waktu_makan, 'Sarapan', 'Siang', 'Malam')";
    
    $result = mysqli_query($koneksi, $sql);
    
    // Simpan hasil ke array meal_plan
    while($row = mysqli_fetch_assoc($result)) {
        $meal_plan[$date][] = $row;
    }
}

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Meal Planner Mingguan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>🗓️ Perencana Makanan</h1>
        <a href="index.php" style="background-color: #3f51b5; color: white;">← Kembali ke Koleksi</a> 
        <button id="dark-mode-toggle">🌙 Dark Mode</button>
        <a href="logout.php" id="logout-btn">Logout</a>
    </header>

    <div class="main-wrapper" style="max-width: 90%; margin: 20px auto;">
        </div>
    <div class="main-wrapper" style="max-width: 90%; margin: 20px auto;">
        <h2>🗓️ Perencana Makanan Mingguan</h2>
        <p>Rencana dari: <?php echo date('d M Y', strtotime($start_date)); ?> hingga <?php echo date('d M Y', strtotime($start_date . ' +6 days')); ?></p>
        
       <div id="meal-planner-grid">
    <?php
    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    for ($i = 0; $i < 7; $i++):
        $date = date('Y-m-d', strtotime($start_date . " +$i days"));
    ?>
    <div class="day-column">
        <h3 class="day-header"><?php echo $days[$i]; ?> (<?php echo date('d/m', strtotime($date)); ?>)</h3>
        
        <?php 
        // Array yang memastikan urutan waktu makan
        $meal_times = ['Sarapan', 'Siang', 'Malam'];
        foreach ($meal_times as $meal):
        ?>
        <div class="meal-slot" data-date="<?php echo $date; ?>" data-meal="<?php echo $meal; ?>">
            <p><?php echo $meal; ?>:</p>
            
            <?php 
            // Menampilkan resep yang sudah direncanakan
            if (isset($meal_plan[$date])):
                foreach($meal_plan[$date] as $m) {
                    if ($m['waktu_makan'] == $meal) {
    echo "<div class='planned-recipe'>";
    echo "<span>" . htmlspecialchars($m['nama']) . "</span>";
    // 💡 Tombol Hapus dengan ID rencana
    echo "<a href='hapus_rencana.php?id=" . $m['id'] . "' class='delete-plan-btn'>❌</a>"; 
    echo "</div>";
}
                }
            endif;
            ?>
            
            <button class="add-meal-btn" data-date="<?php echo $date; ?>" data-meal="<?php echo $meal; ?>">
                + Tambah Resep
            </button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endfor; ?>
</div>
    <script src="script.js"></script>
</body>
</html>