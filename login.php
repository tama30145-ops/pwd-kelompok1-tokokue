<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>
</head>
<body class="login-page">
 <div class="login-container">
    <h2>Login Toko Kue</h2>
    <p>Silakan masuk ke akun Anda</p>
    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" maxlength="50" required autofocus>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" maxlength="100" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
    
</body>
</html>