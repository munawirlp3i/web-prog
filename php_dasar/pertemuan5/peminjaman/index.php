<?php

// BAGIAN LOGIKA

// 1. Panggil mesin koneksi yang sudah kita buat
require '../koneksi.php';

// 2. Siapkan perintah SQL Query
$query = "SELECT * FROM peminjaman";

// 3. Suruh pdo untuk menjalakan perintah query tersebut
$stmt = $pdo->query($query);

// Ambil semua datanya dan tampung ke variable data_peminjaman
$data_peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- BAGIAN TAMPILAN -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman Asisten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class='container'>
        <div class="row mt-3">
            
            <div class="col-md">
                <a href="../index.php" class="btn btn-secondary">Kembali</a>
                <h3>Data Peminjaman</h3>
            </div>
            <div class="col-md-2">
                <a href="tambah.php" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>
        
        <table class="table table-striped" border="1">
            <tr class="table-success">
                <th>No</th>
                <th width="200px;">Peminjam</th>
                <th>Nama Barang</th>
                <th>Ruang</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1;
            foreach ($data_peminjaman as $row) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['peminjam']; ?></td>
                    <td><?= $row['nm_barang']; ?></td>
                    <td><?= $row['ruang']; ?></td>
                    <td><?= $row['tgl']; ?> <?= $row['jam']; ?></td>
                    <td><?= $row['status']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="proses-hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Apakah yakin hapus ?');" class="btn btn-danger">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>

</html>