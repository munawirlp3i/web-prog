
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
                <h3>Tambah Data Peminjaman</h3>
                <a href="index.php" class="btn btn-info">Kembali</a>
            </div>
        </div>

        <form action="proses-tambah.php" method="POST" class="mt-3">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nama Peminjam</label>
                <input type="text" name="peminjam" class="form-control" id="exampleInputEmail1">
            </div>

            <div class="mb-3">
                <label for="nm_barang" class="form-label">Nama Barang</label>
                <input type="text" name="nm_barang" class="form-control" id="nm_barang">
            </div>

            <div class="mb-3">
                <label for="ruang" class="form-label">Ruang</label>
                <input type="text" name="ruang" class="form-control" id="ruang">
            </div>

            <div class="mb-3">
                <label for="tgl" class="form-label">Tanggal </label>
                <input type="date" name="tgl" class="form-control" id="tgl">
            </div>

            <div class="mb-3">
                <label for="jam" class="form-label">Jam</label>
                <input type="time" name="jam" class="form-control" id="jam">
            </div>

             <div class="mb-3">
                <label for="jurusan" class="form-label">Status</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="pending" id="pending">
                    <label class="form-check-label" for="pending">
                        Pending
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="dipinjam" id="dipinjam">
                    <label class="form-check-label" for="dipinjam">
                        Dipinjam
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="selesai" id="selesai">
                    <label class="form-check-label" for="selesai">
                        Selesai
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-success mb-3">Simpan</button>

        </form>



    </div>
</body>

</html>