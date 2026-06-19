<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <div class="sidebar-logo">
        <div class="logo-box">D</div>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="../index.php" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">
                <i class="bi bi-box-seam"></i> <span>Daftar Barang</span>
            </a>
        </li>
        <li>
            <a href="../pages/add_item.php" class="<?= ($current_page == 'add_item.php') ? 'active' : ''; ?>">
                <i class="bi bi-plus-circle"></i> <span>Tambah Barang</span>
            </a>
        </li>
        <li>
            <a href="../pages/search_item.php" class="<?= ($current_page == 'search_item.php') ? 'active' : ''; ?>">
                <i class="bi bi-search"></i> <span>Search</span>
            </a>
        </li>
        <li>
            <a href="../pages/stock_report.php" class="<?= ($current_page == 'stock_report.php') ? 'active' : ''; ?>">
                <i class="bi bi-bar-chart"></i> <span>Laporan Stok</span>
            </a>
        </li>
    </ul>

</div>