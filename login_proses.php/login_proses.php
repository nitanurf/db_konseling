<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username =$_POST['username'];
    $password =$_POST['password'];

    $query = "SElECT * FROM users WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysql_fetch_assoc($result);
        // menverifikasi kata sandi yang diinput dengan hash di database
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "kata sandi salah!";
        }
    } else {
        echo "username tidak ditemukan!";
    }
}
?>