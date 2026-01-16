<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data produk join dengan kategori
$query = "SELECT products.*, categories.nama_kategori 
          FROM products 
          JOIN categories ON products.category_id = categories.id
          ORDER BY products.id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard Admin</h2>
        <a href="tambah_produk.php" class="btn btn-success fw-bold">+ Tambah Produk</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center">
                                <img src="uploads/<?= $row['gambar']; ?>" width="70" class="img-thumbnail rounded">
                            </td>
                            <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                            <td><span class="badge bg-secondary"><?= $row['nama_kategori']; ?></span></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?= $row['stok']; ?></td>
                            
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="detail_produk.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-secondary text-white">
                                        Detail
                                    </a>

                                    <a href="edit_produk.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white">
                                        Edit
                                    </a>

                                    <a href="hapus_produk.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>