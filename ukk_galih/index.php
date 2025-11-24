<?php
include 'fungsi.php';
requireLogin();


$username = $_SESSION['username'] ?? '';


$jumlahBarang = $koneksi->query("SELECT COUNT(*) AS total FROM tbl_barang")->fetch_assoc()['total'];


$jumlahUser = isSuperAdmin() 
    ? $koneksi->query("SELECT COUNT(*) AS total FROM db_user")->fetch_assoc()['total']
    : null;


if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $koneksi->query("DELETE FROM tbl_barang WHERE id = $id");
    header("Location: index.php");
    exit();
}


$items = $koneksi->query("SELECT * FROM tbl_barang")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styleindex.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        nav a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            background: #eee;
            color: #333;
        }
        nav a:hover {
            background: #ddd;
        }
        .dashboard-cards {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            padding: 20px;
            background: #f5f5f5;
            border-radius: 10px;
            width: 200px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .card h3 {
            margin: 0;
        }
        .welcome {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        table th {
            background: #006effff;
        }
    </style>
</head>

<body>
    <div>
        <!-- Navigasi -->
        <nav style="display: flex; gap: 15px;">
            <a href="index.php">📊Dashboard</a>
            <a href="transaksi.php">📝Transaksi</a>
            <?php if (isSuperAdmin()): ?>
                <a href="users.php">👥Users</a>
            <?php endif; ?>
            <a href="logout.php" style="color: red;">🚪Logout</a>
        </nav>

        
        <div class="welcome">
            Selamat datang, <span style="color: blue;"><?= $username ?></span>! 👋
        </div>

       
        <div class="dashboard-cards">
            <div class="card">
                <h3>📦 Total Barang</h3>
                <p style="font-size: 28px; font-weight:bold;"><?= $jumlahBarang ?></p>
            </div>

            <?php if (isSuperAdmin()): ?>
            <div class="card">
                <h3>👥 Total User</h3>
                <p style="font-size: 28px; font-weight:bold;"><?= $jumlahUser ?></p>
            </div>
            <?php endif; ?>
        </div>

        
        <div style="display: flex; justify-content: space-between; margin: 20px 0;">
            <h2>Daftar Barang</h2>
            <a href="tambah_barang.php">+ Tambah Barang</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Stok</th>
                    <th>Tersedia</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item['nama'] ?></td>
                        <td><?= $item['deskripsi'] ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td><?= $item['jumlah_tersedia'] ?></td>
                        <td><?= $item['lokasi'] ?></td>
                        <td>
                            <a href="tambah_barang.php?id=<?= $item['id'] ?>">Edit</a> |
                            <a href="peminjaman.php?action=pinjam&id=<?= $item['id'] ?>">Pinjam</a> |
                            <?php if ($item['jumlah_tersedia'] < $item['jumlah']): ?>
                                <a href="peminjaman.php?action=kembali&id=<?= $item['id'] ?>">Kembalikan</a> |
                            <?php endif; ?>
                            <a href="index.php?delete_id=<?= $item['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</body>

</html>
