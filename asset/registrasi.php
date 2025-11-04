<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="login1.css">
</head>
<body>
    <video autoplay muted loop id="bg-video">
        <source src="asset/" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="login-box">
        <h2>Registrasi</h2>
        <form action="proses_registrasi.php" method="POST">
            <div class="user-box">
                <input type="text" name="username" required="">
                <label>Username</label>
            </div>
            <div class="user-box">
                <input type="password" name="password" required="">
                <label>Password</label>
            </div>
            <div class="btn-wrapper">
                <button type="submit"><i>✔</i> Daftar</button>
            </div>
        </form>
        <p style="color: white; text-align: center; margin-top: 10px;">
            Sudah punya akun? <a href="login.html" style="color: #03e9f4;">Login di sini</a>
        </p>
    </div>
</body>
</html>
