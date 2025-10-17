<?php
session_start();

$username_valid = "unnes";
$password_valid = "12345";

// Jika akses langsung tanpa submit form
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header('Location: index.html');
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $username_valid && $password === $password_valid) {
    // Simpan riwayat login
    $_SESSION['login'][] = [
        'username' => $username,
        'login_at' => date('Y-m-d H:i:s')
    ];

    $jumlah_login = count($_SESSION['login']);
    echo "Selamat Datang, $username, anda telah login sebanyak $jumlah_login kali";
    echo '<br>';
    echo '<a href="logout.php">Logout</a>';
    echo '<pre>';
    var_dump($_SESSION);
} else {
    echo "Username atau Password anda salah!";
}