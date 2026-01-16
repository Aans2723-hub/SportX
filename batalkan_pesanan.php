<?php
session_start();
include 'config/database.php';

// 1. Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Ambil ID Pesanan
$id_order = $_GET['id'];
$user_id  = $_SESSION['user_id'];

// 3. Ambil data pesanan (Kita butuh jumlah & product_id untuk balikin stok)
$query = "SELECT * FROM orders WHERE id = '$id_order' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika pesanan tidak ditemukan atau bukan punya user ini
if (!$data) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='pesanan.php';</script>";
    exit;
}

// 4. Cek Status (Hanya boleh batal jika status masih 'Diproses')
if ($data['status'] != 'Diproses') {
    echo "<script>alert('Pesanan sudah dikirim/selesai, tidak bisa dibatalkan!'); window.location='pesanan.php';</script>";
    exit;
}

// --- PROSES PEMBATALAN ---

// A. Kembalikan Stok Barang (Stok Awal + Jumlah Beli)
$jumlah_beli = $data['jumlah'];
$id_produk   = $data['product_id'];
mysqli_query($conn, "UPDATE products SET stok = stok + $jumlah_beli WHERE id = '$id_produk'");

// B. Hapus Data Pesanan
$delete = mysqli_query($conn, "DELETE FROM orders WHERE id = '$id_order'");

if ($delete) {
    echo "<script>alert('Pesanan berhasil dibatalkan. Stok barang telah dikembalikan.'); window.location='pesanan.php';</script>";
} else {
    echo "<script>alert('Gagal membatalkan pesanan.'); window.location='pesanan.php';</script>";
}
?>