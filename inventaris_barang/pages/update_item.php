<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

if(!isset($_GET['id'])) die("<div class='admin-main'><div class='alert alert-danger'>ID barang tidak ditemukan.</div></div>");
$id = $_GET['id'];

$sql = "SELECT * FROM barang WHERE id_barang=$id";
$result = $conn->query($sql);
if($result->num_rows==0) die("<div class='admin-main'><div class='alert alert-danger'>Barang tidak ditemukan.</div></div>");
$barang = $result->fetch_assoc();

if(isset($_POST['submit'])){
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $supplier = $_POST['supplier'];
    $stok = $_POST['jumlah_stok'];
    $lokasi = $_POST['lokasi'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $tanggal_keluar = $_POST['tanggal_keluar'];

    $update = "UPDATE barang SET
               nama_barang='$nama',
               id_kategori=$kategori,
               id_supplier=$supplier,
               jumlah_stok=$stok,
               lokasi='$lokasi',
               tanggal_masuk='$tanggal_masuk',
               tanggal_keluar=".($tanggal_keluar ? "'$tanggal_keluar'" : "NULL")."
               WHERE id_barang=$id";

    if($conn->query($update) === TRUE){
        $success = "Barang berhasil diupdate!";
        $sql = "SELECT * FROM barang WHERE id_barang=$id";
        $result = $conn->query($sql);
        $barang = $result->fetch_assoc();
    } else $error="Error: ".$conn->error;
}
?>

<div class="admin-main">
    <div class="page-heading"><h2>Edit Barang</h2></div>
    <div class="table-wrapper">
        <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="post">
            <div class="mb-3"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" value="<?=htmlspecialchars($barang['nama_barang'])?>" required></div>
            <div class="mb-3"><label>Kategori</label><input type="number" name="kategori" class="form-control" value="<?=$barang['id_kategori']?>" required></div>
            <div class="mb-3"><label>Supplier</label><input type="number" name="supplier" class="form-control" value="<?=$barang['id_supplier']?>" required></div>
            <div class="mb-3"><label>Jumlah Stok</label><input type="number" name="jumlah_stok" class="form-control" value="<?=$barang['jumlah_stok']?>" required></div>
            <div class="mb-3"><label>Lokasi</label><input type="text" name="lokasi" class="form-control" value="<?=htmlspecialchars($barang['lokasi'])?>" required></div>
            <div class="mb-3"><label>Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control" value="<?=$barang['tanggal_masuk']?>" required></div>
            <div class="mb-3"><label>Tanggal Keluar</label><input type="date" name="tanggal_keluar" class="form-control" value="<?=$barang['tanggal_keluar']?>"></div>
            <button type="submit" name="submit" class="btn btn-primary">Update Barang</button>
            <a href="../index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>