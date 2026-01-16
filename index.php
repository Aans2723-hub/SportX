<?php
include 'config/database.php';
include 'includes/header.php';
?>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Perlengkapan Juara</h1>
        <p class="lead mb-4">Temukan sepatu, jersey, dan alat olahraga terbaik di sini.</p>
        <a href="#produk" class="btn btn-warning btn-lg fw-bold">Belanja Sekarang</a>
    </div>
</header>

<section id="produk" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Produk Terbaru</h2>
        <div class="row">
            <?php
            // Ambil data produk dari database
            $query = "SELECT * FROM products ORDER BY id DESC LIMIT 6";
            $result = mysqli_query($conn, $query);
            
            // Cek jika belum ada produk
            if(mysqli_num_rows($result) == 0) {
                echo '<div class="col-12 text-center py-5"><p class="text-muted">Belum ada produk.</p></div>';
            }

            while($row = mysqli_fetch_assoc($result)) : ?>
            <div class="col-md-4 mb-4">
                <div class="card card-product h-100 shadow-sm">
                    
                    <img src="uploads/<?= $row['gambar']; ?>" 
                         class="card-img-top" 
                         alt="<?= $row['nama_produk']; ?>" 
                         style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold"><?= $row['nama_produk']; ?></h5>
                        <p class="card-text text-danger fw-bold mb-4">
                            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                        </p>
                        <div class="mt-auto">
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="beli.php?id=<?= $row['id']; ?>" class="btn btn-success w-100 fw-bold">Beli Sekarang</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-outline-dark w-100" onclick="return confirm('Silakan Login untuk membeli produk ini.')">Beli Sekarang</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4 mt-auto">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y'); ?> <strong>SportX</strong>. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>