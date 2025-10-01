<?php
session_start();
if(!isser($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>selamat datang, <?php echo $_SESSION['username']; ?>!</h2>
    <p>ini adalah halaman dashboard yang aman.</p>
    <a href="logout.php">Logout</a>
</body>
</html>