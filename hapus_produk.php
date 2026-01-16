<?php
include 'config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // (Opsional) Hapus file gambar fisik dari folder uploads
    $queryGambar = mysqli_query($conn, "SELECT gambar FROM products WHERE id = '$id'");
    $data = mysqli_fetch_assoc($queryGambar);
    if(is_file("uploads/".$data['gambar'])) {
        unlink("uploads/".$data['gambar']);
    }

    // Hapus data dari database
    $query = "DELETE FROM products WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data terhapus!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal menghapus data.";
    }
}
?>