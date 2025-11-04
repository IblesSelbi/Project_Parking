<?php
require 'koneksi.php';

$plat_no = $_POST['plat_no'];
$jenis_kendaraan = $_POST['jenis_kendaraan'];
$tanggal_masuk = $_POST['tanggal_masuk'];

$query = "insert into tbl_kendaraan (plat_no, jenis_kendaraan, tanggal_masuk) values ('$plat_no', '$jenis_kendaraan', '$tanggal_masuk')";
$result = mysqli_query($conn, $query);

if ($result){
    header("Location: parking.html");
    exit;
} else {
    echo "Memasukan Data gagal: " . mysqli_error($conn);
}

?>