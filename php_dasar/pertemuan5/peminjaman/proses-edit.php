<?php

// 1. Panggil Koneksi
require '../koneksi.php';

// 2. Tangkap data dari Form (menggunakan POST)
if($_SERVER["REQUEST_METHOD"] == 'POST') {
    $id = $_POST['id'];
    $nm_pinjam = $_POST['peminjam'];
    $barang = $_POST['nm_barang'];
    $ruang = $_POST['ruang'];
    $tgl = $_POST['tgl'];
    $jam = $_POST['jam'];
    $status = $_POST['status'];

    // 3. Siapkan Query UPATE
    $sql = "UPDATE peminjaman SET peminjam = ?, nm_barang = ?, ruang = ?, tgl = ?, jam = ?, status = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    // 4. Eksekusi query dengan memasukkan array data
    $result = $stmt->execute([$nm_pinjam,$barang,$ruang,$tgl,$jam,$status, $id]);

    // 5 Cek Hasil Eksekusi berhasil atau tidak
    if($result) {
        // 6. Jika berhasil maka redirect ke halaman utama dan munculkan pesan berhasil
        ?>
            <script>
                alert('Berhasil Edit Data');
                document.location.href = 'index.php';
            </script>
        <?php
    } else  {
        // 6. Jika berhasil maka redirect ke halaman utama dan munculkan pesan gagal
        ?>
            <script>
                alert('Gagal Edit Data');
                document.location.href = 'index.php';
            </script>
        <?php
    }
    exit(); 
}





?>