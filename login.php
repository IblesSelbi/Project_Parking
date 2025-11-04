<!-- login.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login1.css">
</head>
<body>
    <video autoplay muted loop id="bg-video">
        <source src="asset/novitec-mclaren-620r.1920x1080.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="login-box">
        <h2>Login</h2>

        <!-- Tampilkan pesan error jika gagal -->
        <?php
        if (isset($_GET['error']) && $_GET['error'] == 1) {
            echo '<p style="color:red; text-align:center;">Username atau password salah!</p>';
        }
        ?>
        
        <form action="proses_login.php" method="POST">
            <div class="user-box">
                <input type="text" name="username" required="">
                <label>Username</label>
            </div>
            <div class="user-box">
                <input type="password" name="password" required="">
                <label>Password</label>
                <div class="btn-wrapper">
                    <button type="submit"><i>✔</i> Submit</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
