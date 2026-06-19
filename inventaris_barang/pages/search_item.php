<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Inisialisasi variabel pencarian
$id_barang = '';
$nama_barang = '';
$stok = '';
$lokasi = '';
$tanggal_masuk = '';
$tanggal_keluar = '';

if(isset($_GET['id_barang'])) $id_barang = trim($_GET['id_barang']);
if(isset($_GET['nama_barang'])) $nama_barang = trim($_GET['nama_barang']);
if(isset($_GET['stok'])) $stok = trim($_GET['stok']);
if(isset($_GET['lokasi'])) $lokasi = trim($_GET['lokasi']);
if(isset($_GET['tanggal_masuk'])) $tanggal_masuk = $_GET['tanggal_masuk'];
if(isset($_GET['tanggal_keluar'])) $tanggal_keluar = $_GET['tanggal_keluar'];

// Query dasar
$sql = "SELECT id_barang, nama_barang, jumlah_stok, lokasi, tanggal_masuk, tanggal_keluar
        FROM barang
        WHERE 1=1";

$params = [];
$types = "";

// Filter ID Barang
if($id_barang !== ''){
    $sql .= " AND id_barang = ?";
    $params[] = $id_barang;
    $types .= "i";
}

// Filter Nama Barang
if($nama_barang !== ''){
    $sql .= " AND nama_barang LIKE ?";
    $params[] = "%$nama_barang%";
    $types .= "s";
}

// Filter Stok
if($stok !== ''){
    $sql .= " AND jumlah_stok = ?";
    $params[] = $stok;
    $types .= "i";
}

// Filter Lokasi
if($lokasi !== ''){
    $sql .= " AND lokasi LIKE ?";
    $params[] = "%$lokasi%";
    $types .= "s";
}

// Filter Tanggal Masuk
if($tanggal_masuk !== ''){
    $sql .= " AND tanggal_masuk >= ?";
    $params[] = $tanggal_masuk;
    $types .= "s";
}

// Filter Tanggal Keluar
if($tanggal_keluar !== ''){
    $sql .= " AND tanggal_keluar <= ?";
    $params[] = $tanggal_keluar;
    $types .= "s";
}

$sql .= " ORDER BY id_barang ASC";

$stmt = $conn->prepare($sql);
if(count($params) > 0){
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="admin-main">

    <div class="page-heading">
        <h2>Search Barang</h2>
        <p class="text-muted mb-0">Cari barang berdasarkan ID, Nama, Stok, Lokasi, atau Tanggal</p>
    </div>

    <div class="table-wrapper">

        <!-- Form Pencarian -->
        <form method="GET" action="">
            <div class="row mb-3">
                <div class="col-md-2 mb-2">
                    <input type="number" name="id_barang" class="form-control" placeholder="ID Barang" value="<?= htmlspecialchars($id_barang) ?>">
                </div>
                <div class="col-md-3 mb-2">
                    <input type="text" name="nama_barang" class="form-control" placeholder="Nama Barang" value="<?= htmlspecialchars($nama_barang) ?>">
                </div>
                <div class="col-md-2 mb-2">
                    <input type="number" name="stok" class="form-control" placeholder="Stok" value="<?= htmlspecialchars($stok) ?>">
                </div>
                <div class="col-md-2 mb-2">
                    <input type="text" name="lokasi" class="form-control" placeholder="Lokasi" value="<?= htmlspecialchars($lokasi) ?>">
                </div>
                <div class="col-md-3 mb-2">
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= htmlspecialchars($tanggal_masuk) ?>">
                </div>
                <div class="col-md-3 mb-2">
                    <input type="date" name="tanggal_keluar" class="form-control" value="<?= htmlspecialchars($tanggal_keluar) ?>">
                </div>
            </div>

            <div class="d-flex gap-2 mb-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                <a href="search_item.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <hr>

        <!-- Tabel Hasil -->
        <?php if($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Lokasi</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id_barang'] ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                                <td><?= $row['jumlah_stok'] ?></td>
                                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                <td><?= $row['tanggal_masuk'] ?></td>
                                <td><?= $row['tanggal_keluar'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning mt-3">
                Tidak ada data yang ditemukan.
            </div>
        <?php endif; ?>

    </div>

</div>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>