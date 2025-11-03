<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyLaundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">MyLaundry</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="beranda.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="transaksi.php">Transaksi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container">
        <div class="">
            <div class="card mt-5">
                <h5 class="card-header text-bg-primary">Transaksi</h5>
                <div class="card-body shadow">
                    <form action="nota.php" method="POST">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama anda">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Barang</label>
                            <input type="text" class="form-control" name="barang" placeholder="Masukkan nama anda">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Banyaknya</label>
                            <input type="number" class="form-control" name="jumlah" placeholder="per Kilogram">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Harga PerKg</label>
                            <input type="number" class="form-control" name="harga" placeholder="Masukkan Harga per Kilogram">
                        </div>
                        <div class="d-grid gap-2 col-12 mt-3">
                            <button class="btn btn-success" type="submit">Proses</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

            <!-- Footer -->
    <footer class="py-2 bg-primary mt-4">
        <div class="container">
            <p class="m-0 text-white">Copyright &copy; Kasimirus Abimanyu | XPPLG1</p><br>
        </div>
    </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>