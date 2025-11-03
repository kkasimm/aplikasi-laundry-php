<?php
$nama = $_POST['nama'];
$barang = $_POST['barang'];
$jumlah = $_POST['jumlah'];
$harga = $_POST['harga'];
$total = $harga * $jumlah;
?>

<!DOCTYPE html>
<html>

<head>
    <title>Hasil Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="mt-4">
            <h2 class=" text-center">MyLaundry</h2>
            <p class="text-center">Jl.Jendral Sudirman No.80</p>
            <hr>

            
                <p class="fs-5"> <b>Invoice:</b> INV-<?php echo date('Ymd'); ?></p>
                <p class="fs-5"> <b>Tanggal:</b> <?php echo date('d F Y'); ?></p>
                <p class="fs-5"> <b>Nama:</b> <?php echo $nama ?></p>
            
            <hr>
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Banyaknya</th>
                        <th>Harga</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $barang; ?></td>
                        <td><?php echo $jumlah; ?>Kg</td>
                        <td>Rp <?php echo number_format($harga, 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($harga * $jumlah, 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
            <hr>
            <h3 class="mt-4 text-center">TERIMAKASIH</h3>
        </div>
    </div>

</body>

</html>