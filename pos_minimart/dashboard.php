<?php
require_once 'config/config.php';
requireLogin();

require_once 'models/User.php';
require_once 'models/Barang.php';
require_once 'models/Penjualan.php';
require_once 'models/Pembelian.php';
require_once 'models/KategoriBarang.php';
require_once 'models/Vendor.php';
require_once 'models/Customer.php';

$database = new Database();
$db = $database->getConnection();

$role = $_SESSION['user_role'];

$penjualan = new Penjualan($db);
$total_penjualan_hari = $penjualan->getTotalPenjualanHari();
$total_penjualan_bulan = $penjualan->getTotalPenjualanBulan();
$total_transaksi_hari = $penjualan->getTotalTransaksiHari();

$barang = new Barang($db);
$total_barang = $barang->getTotalBarang();
$stok_minimum = $barang->getStokMinimum();

$pembelian = new Pembelian($db);
$total_pembelian_bulan = $pembelian->getTotalPembelianBulan();

$kategori = new KategoriBarang($db);
$stmt_kat = $kategori->readAll();
$total_kategori = $stmt_kat->rowCount();

$vendor = new Vendor($db);
$stmt_vendor = $vendor->readAll();
$total_vendor = $stmt_vendor->rowCount();

$customer = new Customer($db);
$stmt_customer = $customer->readAll();
$total_customer = $stmt_customer->rowCount();

$best_seller_query = "SELECT b.nama_barang, b.harga_jual, SUM(dp.jumlah) as total_terjual 
                      FROM detail_penjualan dp 
                      JOIN barang b ON dp.barang_id = b.id 
                      GROUP BY dp.barang_id 
                      ORDER BY total_terjual DESC 
                      LIMIT 5";
$stmt_best = $db->prepare($best_seller_query);
$stmt_best->execute();
$best_sellers = $stmt_best->fetchAll(PDO::FETCH_ASSOC);

$recent_penjualan = [];
$recent_pembelian = [];

$stmt = $penjualan->readRecent(5);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $recent_penjualan[] = $row;
}

$stmt = $pembelian->readRecent(5);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $recent_pembelian[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f5f4;
            color: #333;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #e8f4f2;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid #d0e0dd;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid #d0e0dd;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            color: #2a9d8f;
            font-weight: 700;
        }

        .sidebar-nav {
            list-style: none;
            padding: 15px 0;
        }

        .nav-item {
            margin-bottom: 2px;
        }

        .nav-link {
            display: block;
            padding: 12px 25px;
            color: #264653;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background: #d4ebe7;
            border-left-color: #2a9d8f;
        }

        .nav-link.active {
            background: #2a9d8f;
            color: white;
            border-left-color: #1f7a6e;
        }

        .logout-link {
            color: #e74c3c;
        }

        .logout-link:hover {
            background: #fdeaea;
            border-left-color: #e74c3c;
        }

        .main-content {
            flex: 1;
            margin-left: 220px;
        }

        .top-nav {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
        }

        .top-nav h1 {
            font-size: 1.5rem;
            color: #264653;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: #2a9d8f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }

        .user-details {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: #264653;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: #888;
        }

        .content {
            padding: 25px 30px;
        }

        .welcome-alert {
            background: #2a9d8f;
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .welcome-alert strong {
            font-weight: 700;
        }

        .section-title {
            font-size: 1.2rem;
            color: #264653;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .best-seller-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .best-seller-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e8e8e8;
        }

        .best-seller-img {
            width: 100%;
            height: 150px;
            background: #f5f5f5;
            border-radius: 8px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .best-seller-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .best-seller-img .placeholder {
            color: #ccc;
            font-size: 0.8rem;
        }

        .best-seller-name {
            font-size: 0.9rem;
            color: #264653;
            font-weight: 600;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .best-seller-price {
            font-size: 0.85rem;
            color: #888;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e8e8e8;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            background: #e0f2f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        .stat-icon span {
            color: #2a9d8f;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #2a9d8f;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: #264653;
            margin-bottom: 5px;
        }

        .stat-subtitle {
            font-size: 0.75rem;
            color: #999;
        }

        .tables-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .table-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e8e8e8;
            overflow: hidden;
        }

        .table-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .table-title {
            font-size: 1rem;
            color: #264653;
            font-weight: 600;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px 20px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.85rem;
        }

        .table th {
            background: #fafafa;
            color: #666;
            font-weight: 600;
        }

        .table td {
            color: #555;
        }

        .table tbody tr:hover {
            background: #fafafa;
        }

        .empty-message {
            padding: 30px;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .best-seller-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .best-seller-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .tables-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>

        <main class="main-content">
            <header class="top-nav">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                </div>
            </header>

            <div class="content">
                <div class="welcome-alert">
                    Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?>!</strong> 
                    Anda login sebagai <strong><?php echo ucfirst($_SESSION['user_role']); ?></strong>.
                </div>

                <h2 class="section-title">Best Seller</h2>
                <div class="best-seller-grid">
                    <?php if (empty($best_sellers)): ?>
                        <?php for ($i = 0; $i < 5; $i++): ?>
                        <div class="best-seller-card">
                            <div class="best-seller-img">
                                <span class="placeholder">[ Gambar Buku ]</span>
                            </div>
                            <div class="best-seller-name">Nama Buku</div>
                            <div class="best-seller-price">Rp. 0</div>
                        </div>
                        <?php endfor; ?>
                    <?php else: ?>
                        <?php foreach ($best_sellers as $item): ?>
                        <div class="best-seller-card">
                            <div class="best-seller-img">
                                <span class="placeholder">[ Gambar Buku ]</span>
                            </div>
                            <div class="best-seller-name"><?php echo $item['nama_barang']; ?></div>
                            <div class="best-seller-price"><?php echo formatCurrency($item['harga_jual']); ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php for ($i = count($best_sellers); $i < 5; $i++): ?>
                        <div class="best-seller-card">
                            <div class="best-seller-img">
                                <span class="placeholder">[ Gambar Buku ]</span>
                            </div>
                            <div class="best-seller-name">-</div>
                            <div class="best-seller-price">-</div>
                        </div>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>

                <h2 class="section-title">Ringkasan Statistik</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><span>💰</span></div>
                        <div class="stat-label">Penjualan hari ini</div>
                        <div class="stat-value"><?php echo formatCurrency($total_penjualan_hari ?? 0); ?></div>
                        <div class="stat-subtitle">Total pendapatan hari ini</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><span>📊</span></div>
                        <div class="stat-label">Transaksi hari ini</div>
                        <div class="stat-value"><?php echo $total_transaksi_hari ?? 0; ?></div>
                        <div class="stat-subtitle">Jumlah transaksi</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><span>📚</span></div>
                        <div class="stat-label">Total Buku</div>
                        <div class="stat-value"><?php echo $total_barang ?? 0; ?></div>
                        <div class="stat-subtitle">Jumlah jenis buku</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><span>📁</span></div>
                        <div class="stat-label">Kategori</div>
                        <div class="stat-value"><?php echo $total_kategori ?? 0; ?></div>
                        <div class="stat-subtitle">Jumlah kategori</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><span>🏢</span></div>
                        <div class="stat-label">Vendor</div>
                        <div class="stat-value"><?php echo $total_vendor ?? 0; ?></div>
                        <div class="stat-subtitle">Jumlah vendor</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><span>👥</span></div>
                        <div class="stat-label">Pelanggan</div>
                        <div class="stat-value"><?php echo $total_customer ?? 0; ?></div>
                        <div class="stat-subtitle">Jumlah pelanggan</div>
                    </div>
                </div>

                <div class="tables-grid">
                    <div class="table-card">
                        <div class="table-header">
                            <h3 class="table-title">Penjualan Terbaru</h3>
                        </div>
                        <?php if (empty($recent_penjualan)): ?>
                            <div class="empty-message">Tidak ada data penjualan</div>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No. Transaksi</th>
                                        <th>Total</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_penjualan as $row): ?>
                                    <tr>
                                        <td><?php echo $row['no_transaksi']; ?></td>
                                        <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>

                    <div class="table-card">
                        <div class="table-header">
                            <h3 class="table-title">Pembelian Terbaru</h3>
                        </div>
                        <?php if (empty($recent_pembelian)): ?>
                            <div class="empty-message">Tidak ada data pembelian</div>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No. Faktur</th>
                                        <th>Total</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_pembelian as $row): ?>
                                    <tr>
                                        <td><?php echo $row['no_faktur']; ?></td>
                                        <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pembelian'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
