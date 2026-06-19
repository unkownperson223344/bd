<?php
include 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="admin-main">
    <div class="page-heading">
        <h2>Daftar Barang</h2>
    </div>

    <div class="table-wrapper">

        <a href="pages/add_item.php" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> ADD</a>

        <div class="table-responsive">
            <?php
            $sql = "SELECT b.id_barang,b.nama_barang,k.nama_kategori,s.nama_supplier,b.jumlah_stok,b.lokasi,b.tanggal_masuk,b.tanggal_keluar
                    FROM barang b
                    INNER JOIN kategori k ON b.id_kategori = k.id_kategori
                    INNER JOIN supplier s ON b.id_supplier = s.id_supplier
                    ORDER BY b.id_barang ASC";
            $result = $conn->query($sql);

            if($result->num_rows > 0){
                echo "<table class='table table-striped table-hover'>";
                echo "<thead><tr>
                        <th>ID</th><th>Nama Barang</th><th>Kategori</th><th>Supplier</th>
                        <th>Stok</th><th>Lokasi</th><th>Tanggal Masuk</th><th>Tanggal Keluar</th>
                        <th>Aksi</th>
                      </tr></thead><tbody>";

                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>{$row['id_barang']}</td>
                        <td>{$row['nama_barang']}</td>
                        <td>{$row['nama_kategori']}</td>
                        <td>{$row['nama_supplier']}</td>
                        <td>{$row['jumlah_stok']}</td>
                        <td>{$row['lokasi']}</td>
                        <td>{$row['tanggal_masuk']}</td>
                        <td>{$row['tanggal_keluar']}</td>
                        <td>
                            <a href='pages/update_item.php?id={$row['id_barang']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='pages/delete_item.php?id={$row['id_barang']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a>
                        </td>
                      </tr>";
                }
                echo "</tbody></table>";
            }else{
                echo "<div class='alert alert-info'>Tidak ada data barang.</div>";
            }
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>