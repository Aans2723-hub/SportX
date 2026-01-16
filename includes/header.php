<?php 
// 1. Cek status session agar tidak error "Headers already sent"
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportX - Toko Olahraga Modern</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fst-italic" href="index.php">
                SPORT<span class="text-danger">X</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin.php">Dashboard</a></li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="pesanan.php">Pesanan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-warning text-dark ms-2 px-4" href="logout.php">Logout</a>
                        </li>

                    <?php else: ?>
                        
                        <li class="nav-item">
                            <a class="btn btn-outline-light ms-2 px-4" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary text-white ms-2 px-4 shadow-sm" href="register.php">Daftar</a>
                        </li>
                        
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>