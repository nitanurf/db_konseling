<!DOCTYPE html>
<html>
<head>
    <title>Halaman Login</title>
    <link rel="stylesheet" href="style.css>
</head>
<body>
    <div class="login-box">
        h2>login</h2>
        <from action="login_proses.php" method="POST">
            <div class="textbox">
                <input type="text" placeholder="Username" name="username" required>
            </div>
            <div class="textbox">
                <input type="password" placeholder="password" name="password" required>
            </div>
                <input class="button" type="submit" name="login" value="login">
            </form>
        </div>
</body>
</html>