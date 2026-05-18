<?php 
include 'koneksi.php'; 

// Logika Tambah Data [cite: 141]
if(isset($_POST['tambah'])) {
    $nama = $_POST['nama_pasien'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_hp'];
    $tgl = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    
    mysqli_query($conn, "INSERT INTO pasien VALUES ('', '$nama', '$alamat', '$hp', '$tgl', '$jk')");
    header("Location: pasien.php");
}

// Logika Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pasien WHERE id_pasien=$id");
    header("Location: pasien.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3">⬅️ Kembali</a>
    <h2 class="mb-4">Data Pasien Klinik</h2>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4"><input type="text" name="nama_pasien" class="form-control" placeholder="Nama Pasien" required></div>
                <div class="col-md-4"><input type="text" name="no_hp" class="form-control" placeholder="No HP" required></div>
                <div class="col-md-4"><input type="date" name="tanggal_lahir" class="form-control" required></div>
                <div class="col-md-6"><textarea name="alamat" class="form-control" placeholder="Alamat"></textarea></div>
                <div class="col-md-4">
                    <select name="jenis_kelamin" class="form-select">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button></div>
            </div>
        </form>
    </div>

    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-primary">
            <tr>
                <th>ID</th><th>Nama</th><th>Alamat</th><th>No. HP</th><th>Lahir</th><th>Gender</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM pasien");
            while($row = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><?= $row['id_pasien'] ?></td>
                    <td><?= $row['nama_pasien'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td><?= $row['no_hp'] ?></td>
                    <td><?= $row['tanggal_lahir'] ?></td>
                    <td><?= $row['jenis_kelamin'] ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_pasien'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
