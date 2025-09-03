<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Gantilah informasi login berikut dengan informasi yang sesuai
    $valid_username = 'CRT@gmail.com';
    $valid_password = 'admin123';

    // Ambil data dari form
    $user_input_username = $_POST['email'];
    $user_input_password = $_POST['password'];

    // Periksa apakah informasi login valid
    if ($user_input_username == $valid_username && $user_input_password == $valid_password) {
        // Informasi login benar, set session dan redirect ke halaman selamat datang
        $_SESSION['username'] = $valid_username;
        header('Location: index.html');
        exit();
    } else {
        // Informasi login salah, redirect ke halaman login dengan pesan error
        header('Location: login.html?error=1');
        exit();
    }
} else {
    // Redirect jika form tidak disubmit
    header('Location: index.html');
    exit();
}
?>
