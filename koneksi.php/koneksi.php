</php
$host = 'localhost';
$username = 'root'; // Sesuai dengan konfigurasi XAMPP Anda
$password = ''; // Kata sandi kosong secara default
$database = 'db_login';

$koneksi = mysql_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>