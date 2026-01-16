<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if (isset($_POST['submit'])) {
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['category_id'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];
    $deskripsi= $_POST['deskripsi'];

    // Logika Upload Gambar
    $gambarName = $_FILES['gambar']['name'];
    $gambarTmp  = $_FILES['gambar']['tmp_name'];
    $uploadDir  = 'uploads/';
    
    // Rename gambar agar unik (mencegah nama file sama)
    $fileExt = strtolower(pathinfo($gambarName, PATHINFO_EXTENSION));
    $newGambarName = uniqid() . '.' . $fileExt;
    
    // Validasi ekstensi
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    
    if (in_array($fileExt, $allowed)) {
        move_uploaded_file($gambarTmp, $uploadDir . $newGambarName);

        $query = "INSERT INTO products (category_id, nama_produk, deskripsi, harga, stok, gambar) 
                VALUES ('$kategori', '$nama', '$deskripsi', '$harga', '$stok', '$newGambarName')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Produk Berhasil Ditambahkan!'); window.location='admin.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Gagal menyimpan ke database.</div>";
        }
    } else {
        echo "<script>alert('Format gambar harus JPG, PNG, atau WEBP!');</script>";
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Tambah Produk Baru</h4>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php 
                                    $cat = mysqli_query($conn, "SELECT * FROM categories");
                                    while($c = mysqli_fetch_assoc($cat)) {
                                        echo "<option value='".$c['id']."'>".$c['nama_kategori']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Gambar Produk</label>
                            <input type="file" name="gambar" class="form-control" required>
                            <small class="text-muted">Format: jpg, png, webp</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary">Simpan Produk</button>
                            <a href="admin.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>