<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 1. Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}
$id = $_GET['id'];

// 2. Ambil Data Produk Lengkap
$query = "SELECT products.*, categories.nama_kategori 
          FROM products 
          JOIN categories ON products.category_id = categories.id
          WHERE products.id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='admin.php';</script>";
    exit;
}
?>

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Detail Produk</h4>
            <a href="admin.php" class="btn btn-sm btn-light fw-bold">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 text-center">
                    <div class="border p-2 rounded bg-light">
                        <img src="uploads/<?= $data['gambar']; ?>" class="img-fluid rounded" style="max-height: 400px; object-fit: contain;">
                    </div>
                </div>

                <div class="col-md-7">
                    <h3 class="fw-bold mb-3"><?= $data['nama_produk']; ?></h3>
                    
                    <table class="table table-striped">
                        <tr>
                            <th width="150">Kategori</th>
                            <td><span class="badge bg-secondary fs-6"><?= $data['nama_kategori']; ?></span></td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td><span class="text-danger fw-bold fs-5">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></span></td>
                        </tr>
                        <tr>
                            <th>Stok Tersedia</th>
                            <td><?= $data['stok']; ?> Unit</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td><?= nl2br($data['deskripsi']); ?></td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <a href="edit_produk.php?id=<?= $data['id']; ?>" class="btn btn-info text-white px-4 fw-bold">
                            <i class="bi bi-pencil"></i> Edit Produk
                        </a>
                        <a href="admin.php" class="btn btn-outline-secondary px-4 ms-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>