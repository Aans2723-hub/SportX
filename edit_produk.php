<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 1. AMBIL ID DARI URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}
$id = $_GET['id'];

// 2. AMBIL DATA PRODUK LAMA
$query  = "SELECT * FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='admin.php';</script>";
    exit;
}

// 3. PROSES UPDATE DATA JIKA TOMBOL DIKLIK
if (isset($_POST['update'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori  = $_POST['category_id'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambarLama = $_POST['gambar_lama'];

    // Cek apakah user upload gambar baru?
    if ($_FILES['gambar']['error'] === 4) {
        // Jika tidak upload, pakai gambar lama
        $gambar = $gambarLama;
    } else {
        // Jika upload gambar baru
        $gambarName = $_FILES['gambar']['name'];
        $gambarTmp  = $_FILES['gambar']['tmp_name'];
        $fileExt    = strtolower(pathinfo($gambarName, PATHINFO_EXTENSION));
        $gambar     = uniqid() . '.' . $fileExt;
        
        // Hapus gambar lama dari folder agar tidak menumpuk sampah
        if (file_exists("uploads/" . $gambarLama)) {
            unlink("uploads/" . $gambarLama);
        }

        // Upload gambar baru
        move_uploaded_file($gambarTmp, 'uploads/' . $gambar);
    }

    // Query Update
    $queryUpdate = "UPDATE products SET 
                    category_id = '$kategori',
                    nama_produk = '$nama',
                    deskripsi   = '$deskripsi',
                    harga       = '$harga',
                    stok        = '$stok',
                    gambar      = '$gambar'
                    WHERE id    = '$id'";

    if (mysqli_query($conn, $queryUpdate)) {
        echo "<script>alert('Produk Berhasil Diubah!'); window.location='admin.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal mengubah data.</div>";
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0 fw-bold">Edit Produk</h4>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">

                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php 
                                    $cat = mysqli_query($conn, "SELECT * FROM categories");
                                    while($c = mysqli_fetch_assoc($cat)) {
                                        // Cek biar kategori lama terpilih otomatis (Selected)
                                        $selected = ($c['id'] == $data['category_id']) ? 'selected' : '';
                                        echo "<option value='".$c['id']."' $selected>".$c['nama_kategori']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="d-block">Gambar Produk</label>
                            <img src="uploads/<?= $data['gambar']; ?>" width="120" class="img-thumbnail mb-2">
                            <input type="file" name="gambar" class="form-control">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="update" class="btn btn-warning fw-bold">Update Produk</button>
                            <a href="admin.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>