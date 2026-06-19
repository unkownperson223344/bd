<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

if(!isset($_GET['id'])) die("<div class='admin-main'><div class='alert alert-danger'>ID barang tidak ditemukan.</div></div>");
$id = $_GET['id'];

// Hapus transaksi terkait
$conn->query("DELETE FROM transaksi WHERE id_barang=$id");

// Hapus barang
$sql="DELETE FROM barang WHERE id_barang=$id";

if($conn->query($sql)===TRUE){
    echo "<div class='admin-main'><div class='alert alert-success'>Barang dan transaksi terkait berhasil dihapus!</div>";
    echo "<a href='../index.php' class='btn btn-primary mt-3'>Kembali ke Daftar Barang</a></div>";
}else{
    echo "<div class='admin-main'><div class='alert alert-danger'>Error: ".$conn->error."</div>";
    echo "<a href='../index.php' class='btn btn-primary mt-3'>Kembali ke Daftar Barang</a></div>";
}

include '../includes/footer.php';
?>