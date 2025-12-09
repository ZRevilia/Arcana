<?php
// Deteksi halaman saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar">
    <div class="sidebar-header">
        <h2>Logo</h2>
    </div>
    
    <ul class="sidebar-nav">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
                Dashboard
            </a>
        </li>
        
        <?php if ($role === 'admin' || $role === 'kasir'): ?>
        <li class="nav-item">
            <a href="penjualan.php" class="nav-link <?php echo ($current_page === 'penjualan.php') ? 'active' : ''; ?>">
                Penjualan
            </a>
        </li>
        <li class="nav-item">
            <a href="laporan_penjualan.php" class="nav-link <?php echo ($current_page === 'laporan_penjualan.php') ? 'active' : ''; ?>">
                Laporan Penjualan
            </a>
        </li>
        <?php endif; ?>
        
        <?php if ($role === 'admin' || $role === 'gudang'): ?>
        <li class="nav-item">
            <a href="barang.php" class="nav-link <?php echo ($current_page === 'barang.php') ? 'active' : ''; ?>">
                Data Buku
            </a>
        </li>
        <li class="nav-item">
            <a href="pembelian.php" class="nav-link <?php echo ($current_page === 'pembelian.php') ? 'active' : ''; ?>">
                Pembelian
            </a>
        </li>
        <li class="nav-item">
            <a href="stok.php" class="nav-link <?php echo ($current_page === 'stok.php') ? 'active' : ''; ?>">
                Stok Buku
            </a>
        </li>
        <?php endif; ?>
        
        <?php if ($role === 'admin'): ?>
        <li class="nav-item">
            <a href="kategori.php" class="nav-link <?php echo ($current_page === 'kategori.php') ? 'active' : ''; ?>">
                Kategori Buku
            </a>
        </li>
        <li class="nav-item">
            <a href="vendor.php" class="nav-link <?php echo ($current_page === 'vendor.php') ? 'active' : ''; ?>">
                Vendor
            </a>
        </li>
        <li class="nav-item">
            <a href="customer.php" class="nav-link <?php echo ($current_page === 'customer.php') ? 'active' : ''; ?>">
                Pelanggan
            </a>
        </li>
        <li class="nav-item">
            <a href="users.php" class="nav-link <?php echo ($current_page === 'users.php') ? 'active' : ''; ?>">
                Manajemen User
            </a>
        </li>
        <?php endif; ?>
        
        <li class="nav-item">
            <a href="logout.php" class="nav-link logout-link">
                Logout
            </a>
        </li>
    </ul>
</nav>
