<?php


?>

<!-- BAGIAN TAMPILAN -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Asisten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class='container'>
        <div class="row mt-3">
            <div class="col-md">
                <h3>SISTEM ASISTEN</h3>
            </div>
        </div>
        <hr>

        <div class="row">

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Anggota</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary"></h6>
                        <p class="card-text">Pengelolaan data anggota</p>
                        <a href="anggota/index.php" class="btn btn-primary">Buka Data</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Peminjaman</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary"></h6>
                        <p class="card-text">Pengelolaan data Peminjaman</p>
                        <a href="peminjaman/index.php" class="btn btn-primary">Buka Data</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>