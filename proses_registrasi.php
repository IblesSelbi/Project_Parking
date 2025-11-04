<?php
require 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "insert into tbl_user (username, password) values ('$username', '$password')";
$result = mysqli_query($conn, $query);

if ($result){
    header("Location: login.php");
    exit;
} else {
    echo "Registrasi gagal: " . mysqli_error($conn);
}

?>