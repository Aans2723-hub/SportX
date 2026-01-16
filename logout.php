<?php
session_start(); // 1. Mengaktifkan session agar bisa diakses

// 2. Menghapus semua variabel session
$_SESSION = [];
session_unset();

// 3. Menghancurkan session sepenuhnya
session_destroy();

// 4. Redirect (mengalihkan) kembali ke halaman utama atau login
// Kita pakai JavaScript agar bisa menampilkan pesan alert
echo "<script>
        alert('Anda berhasil logout!');
        window.location = 'index.php';
    </script>";
exit;
?>