<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$sql="SELECT b.id_barang,b.nama_barang,k.nama_kategori,s.nama_supplier,b.jumlah_stok,b.lokasi
      FROM barang b
      INNER JOIN kategori k ON b.id_kategori=k.id_kategori
      INNER JOIN supplier s ON b.id_supplier=s.id_supplier
      ORDER BY b.nama_barang ASC";
$result=$conn->query($sql);

$total_sql="SELECT SUM(jumlah_stok) AS total_stok FROM barang";
$total_result=$conn->query($total_sql);
$total=$total_result->fetch_assoc()['total_stok'];
?>

<div class="admin-main">
    <div class="page-heading">
        <h2>Laporan Stok Barang</h2>
        <p>Total Stok Semua Barang: <strong><?= $total ?></strong></p>
    </div>
    <div class="table-wrapper">

        <?php
        if($result->num_rows>0){
            echo "<table class='table table-bordered table-striped'><thead>
                  <tr><th>ID</th><th>Nama Barang</th><th>Kategori</th><th>Supplier</th>
                  <th>Stok</th><th>Lokasi</th></tr></thead><tbody>";

            while($row=$result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id_barang']}</td>
                        <td>{$row['nama_barang']}</td>
                        <td>{$row['nama_kategori']}</td>
                        <td>{$row['nama_supplier']}</td>
                        <td>{$row['jumlah_stok']}</td>
                        <td>{$row['lokasi']}</td>
                      </tr>";
            }
            echo "</tbody></table>";
        }else{
            echo "<p>Tidak ada data barang.</p>";
        }
        ?>

    </div>
</div>

<?php include '../includes/footer.php'; ?>