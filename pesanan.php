<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$query = "SELECT orders.*, products.nama_produk, products.gambar 
          FROM orders 
          JOIN products ON orders.product_id = products.id 
          WHERE orders.user_id = '$id_user' 
          ORDER BY orders.id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-5 mb-5">
    <h2 class="mb-4 fw-bold">Riwayat Pesanan Saya</h2>
    
    <div class="card shadow">
        <div class="card-body">
            <?php if(mysqli_num_rows($result) == 0): ?>
                <div class="text-center py-5">
                    <p class="text-muted">Belum ada pesanan.</p>
                    <a href="index.php" class="btn btn-primary">Belanja Sekarang</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th> </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="uploads/<?= $row['gambar']; ?>" width="60" class="me-3 rounded img-thumbnail">
                                        <span class="fw-bold"><?= $row['nama_produk']; ?></span>
                                    </div>
                                </td>
                                <td><?= $row['tanggal']; ?></td>
                                <td class="text-center"><?= $row['jumlah']; ?></td>
                                <td class="fw-bold">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                
                                <td>
                                    <?php 
                                    $statusClass = 'bg-secondary';
                                    if($row['status'] == 'Diproses') $statusClass = 'bg-info text-dark';
                                    if($row['status'] == 'Dikirim') $statusClass = 'bg-warning text-dark';
                                    if($row['status'] == 'Selesai') $statusClass = 'bg-success';
                                    ?>
                                    <span class="badge <?= $statusClass; ?>"><?= $row['status']; ?></span>
                                </td>

                                <td class="text-center">
                                    <?php if($row['status'] == 'Diproses'): ?>
                                        <a href="batalkan_pesanan.php?id=<?= $row['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger fw-bold"
                                           onclick="return confirm('Yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')">
                                           Batalkan
                                        </a>
                                    <?php else: ?>
                                        <small class="text-muted">-</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>