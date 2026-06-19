<?php
include 'config/database.php';

if($conn){
    echo "Koneksi ke database berhasil!";
} else {
    echo "Koneksi gagal!";
}
?>