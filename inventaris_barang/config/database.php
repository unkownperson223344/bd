<?php
$host = "localhost";
$user = "erza";
$pass = "erza02";
$db = "inventaris";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}
?>