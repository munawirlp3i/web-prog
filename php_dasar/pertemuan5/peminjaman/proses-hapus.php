<?php

// 1. Koneksi
require '../koneksi.php';

// 2. Tangkap ID data yg akan dihapus
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Siapkan query hapus
    $sql = "DELETE FROM peminjaman WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    // Eksekusi
    $result = $stmt->execute([$id]);

    if($result) {
    // 6. Jika berhasil maka redirect ke halaman utama dan munculkan pesan berhasil
        ?>
            <script>
                alert('Berhasil hapus data');
                document.location.href = 'index.php';
            </script>
        <?php
    } else  {
        // 6. Jika berhasil maka redirect ke halaman utama dan munculkan pesan gagal
        ?>
            <script>
                alert('Gagal hapus data');
                document.location.href = 'index.php';
            </script>
        <?php
    }
}

// Kembali ke halaman utama
// header("Location: index.php");
// exit;


?>