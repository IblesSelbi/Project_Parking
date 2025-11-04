<?php
session_start();
require 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM tbl_user WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);

// Langsung dicek di query, karena password-nya tidak di-hash
if (mysqli_num_rows($result) === 1) {
    $_SESSION['username'] = $username;
    header("Location: home.html");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
?>
    