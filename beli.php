<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// 1. Cek Login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login dulu!'); window.location='login.php';</script>";
    exit;
}

// 2. Ambil ID Produk
$id_produk = $_GET['id'];
$query = "SELECT * FROM products WHERE id = '$id_produk'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// 3. Proses Pembelian saat tombol ditekan
if (isset($_POST['beli'])) {
    $user_id = $_SESSION['user_id'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $jumlah = $_POST['jumlah'];
    $total_harga = $data['harga'] * $jumlah;
    $tanggal = date('Y-m-d');

    // Cek stok cukup atau tidak
    if ($jumlah > $data['stok']) {
        echo "<script>alert('Stok tidak cukup!');</script>";
    } else {
        // Simpan ke database
        $insert = "INSERT INTO orders (user_id, product_id, tanggal, alamat, jumlah, total_harga) 
                   VALUES ('$user_id', '$id_produk', '$tanggal', '$alamat', '$jumlah', '$total_harga')";
        
        if (mysqli_query($conn, $insert)) {
            // Kurangi Stok Produk
            $sisa_stok = $data['stok'] - $jumlah;
            mysqli_query($conn, "UPDATE products SET stok = '$sisa_stok' WHERE id = '$id_produk'");

            echo "<script>alert('Pesanan Berhasil! Terima kasih.'); window.location='pesanan.php';</script>";
        } else {
            echo "<script>alert('Gagal memproses pesanan.');</script>";
        }
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Konfirmasi Pembelian</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="uploads/<?= $data['gambar']; ?>" class="img-fluid rounded mb-3">
                            <h5 class="fw-bold"><?= $data['nama_produk']; ?></h5>
                            <p class="text-danger fw-bold">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></p>
                            <p class="text-muted small">Sisa Stok: <?= $data['stok']; ?></p>
                        </div>

                        <div class="col-md-8">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Nama Pemesan</label>
                                    <input type="text" class="form-control" value="<?= $_SESSION['nama'] ?? 'User'; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jumlah Beli</label>
                                    <input type="number" name="jumlah" class="form-control" min="1" max="<?= $data['stok']; ?>" value="1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat Pengiriman</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap..." required></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" name="beli" class="btn btn-success fw-bold">Proses Pesanan</button>
                                    <a href="index.php" class="btn btn-secondary mt-2">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>