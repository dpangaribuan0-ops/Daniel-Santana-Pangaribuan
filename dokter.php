<?php 
include 'koneksi.php'; 

// Logika Tambah Data Dokter [cite: 149-150]
if(isset($_POST['tambah'])) {
    $nama = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];
    $jadwal = $_POST['jadwal_praktek'];
    
    mysqli_query($conn, "INSERT INTO dokter (nama_dokter, spesialis, jadwal_praktek) VALUES ('$nama', '$spesialis', '$jadwal')");
    header("Location: dokter.php");
}

// Logika Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM dokter WHERE id_dokter=$id");
    header("Location: dokter.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dokter - Klinik Sehat Sentosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3">⬅️ Kembali ke Dashboard</a>
    <h2 class="mb-4">Manajemen Tenaga Medis (Dokter)</h2>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="nama_dokter" class="form-control" placeholder="Nama Lengkap Dokter" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="spesialis" class="form-control" placeholder="Spesialis (Contoh: Umum/Anak)" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="jadwal_praktek" class="form-control" placeholder="Jadwal (Contoh: Senin-Jumat)" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
                </div>
            </div>
        </form>
    </div>

    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-primary">
            <tr>
                <th>ID</th><th>Nama Dokter</th><th>Spesialis</th><th>Jadwal Praktek</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM dokter");
            while($row = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><?= $row['id_dokter'] ?></td>
                    <td><?= $row['nama_dokter'] ?></td>
                    <td><?= $row['spesialis'] ?></td>
                    <td><?= $row['jadwal_praktek'] ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_dokter'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus dokter ini, Lek?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
