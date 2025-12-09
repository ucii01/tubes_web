<?php
session_start(); 
include 'koneksi.php'; // Pastikan koneksi.php sudah benar (db_resep_pribadi)

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM pengguna WHERE username = '$username'";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) == 1) {
       $user = mysqli_fetch_assoc($result);
        
        // 🔑 Verifikasi Password menggunakan BCrypt
    if (password_verify($password, $user['password'])) {
        // Password cocok, buat session
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $user['username'];

            // Redirect ke halaman utama (index.php)
            header("Location: index.php");
            exit;

        }
    } else {
        $message = "Username atau Password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Resep Pribadi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Akses Resep Pribadi</h2>
        <?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>
        <form action="login.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>