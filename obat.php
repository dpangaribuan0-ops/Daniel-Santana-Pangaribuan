<?php 
include 'koneksi.php'; 

// Logika Tambah Data Obat [cite: 157-158]
if(isset($_POST['tambah'])) {
    $nama  = $_POST['nama_obat'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];
    
    mysqli_query($conn, "INSERT INTO obat (nama_obat, stok, harga) VALUES ('$nama', '$stok', '$harga')");
    header("Location: obat.php");
}

// Logika Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM obat WHERE id_obat=$id");
    header("Location: obat.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stok Obat - Klinik Sehat Sentosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3">⬅️ Kembali ke Dashboard</a>
    <h2 class="mb-4">Manajemen Stok Obat (Apotek)</h2>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="nama_obat" class="form-control" placeholder="Nama Obat" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="stok" class="form-control" placeholder="Jumlah Stok" required>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga" class="form-control" placeholder="Harga Satuan" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="tambah" class="btn btn-success w-100">Tambah Obat</button>
                </div>
            </div>
        </form>
    </div>

    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Nama Obat</th>
                <th>Stok Tersedia</th>
                <th>Harga Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM obat");
            while($row = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><?= $row['id_obat'] ?></td>
                    <td><?= $row['nama_obat'] ?></td>
                    <td>
                        <span class="badge <?= $row['stok'] < 10 ? 'bg-danger' : 'bg-primary' ?>">
                            <?= $row['stok'] ?>
                        </span>
                    </td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_obat'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus obat ini dari stok, Lek?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
