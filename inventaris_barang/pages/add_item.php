<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

if(isset($_POST['submit'])){
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $supplier = $_POST['supplier'];
    $stok = $_POST['jumlah_stok'];
    $lokasi = $_POST['lokasi'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    $sql = "INSERT INTO barang (nama_barang,id_kategori,id_supplier,jumlah_stok,lokasi,tanggal_masuk)
            VALUES ('$nama',$kategori,$supplier,$stok,'$lokasi','$tanggal_masuk')";
    if($conn->query($sql) === TRUE){
        $success = "Barang berhasil ditambahkan!";
    }else{
        $error = "Error: ".$conn->error;
    }
}
?>

<div class="admin-main">
    <div class="page-heading"><h2>Tambah Barang Baru</h2></div>
    <div class="table-wrapper">

        <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="post">
            <div class="mb-3"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" required></div>
            <div class="mb-3"><label>Kategori</label><input type="number" name="kategori" class="form-control" required></div>
            <div class="mb-3"><label>Supplier</label><input type="number" name="supplier" class="form-control" required></div>
            <div class="mb-3"><label>Jumlah Stok</label><input type="number" name="jumlah_stok" class="form-control" required></div>
            <div class="mb-3"><label>Lokasi</label><input type="text" name="lokasi" class="form-control" required></div>
            <div class="mb-3"><label>Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control" required></div>
            <button type="submit" name="submit" class="btn btn-primary">Tambah Barang</button>
        </form>

    </div>
</div>

<?php include '../includes/footer.php'; ?>