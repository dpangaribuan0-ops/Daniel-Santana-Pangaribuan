<?php 
include 'koneksi.php'; 

// Logika Tambah Rekam Medis [cite: 165-167]
if(isset($_POST['tambah'])) {
    $id_pasien = $_POST['id_pasien'];
    $id_dokter = $_POST['id_dokter'];
    $tanggal   = $_POST['tanggal_periksa'];
    $diagnosis = $_POST['diagnosis'];
    $tindakan  = $_POST['tindakan'];
    
    $query = "INSERT INTO rekam_medis (id_pasien, id_dokter, tanggal_periksa, diagnosis, tindakan) 
              VALUES ('$id_pasien', '$id_dokter', '$tanggal', '$diagnosis', '$tindakan')";
    
    mysqli_query($conn, $query);
    header("Location: rekam_medis.php");
}

// Logika Hapus
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM rekam_medis WHERE id_rekam=$id");
    header("Location: rekam_medis.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekam Medis - Klinik Sehat Sentosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3">⬅️ Kembali ke Dashboard</a>
    <h2 class="mb-4">Catatan Rekam Medis Pasien</h2>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Pilih Pasien</label>
                    <select name="id_pasien" class="form-select" required>
                        <?php
                        $p = mysqli_query($conn, "SELECT id_pasien, nama_pasien FROM pasien");
                        while($rp = mysqli_fetch_array($p)) {
                            echo "<option value='".$rp['id_pasien']."'>".$rp['nama_pasien']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pilih Dokter</label>
                    <select name="id_dokter" class="form-select" required>
                        <?php
                        $d = mysqli_query($conn, "SELECT id_dokter, nama_dokter FROM dokter");
                        while($rd = mysqli_fetch_array($d)) {
                            echo "<option value='".$rd['id_dokter']."'>".$rd['nama_dokter']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Periksa</label>
                    <input type="date" name="tanggal_periksa" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <textarea name="diagnosis" class="form-control" placeholder="Diagnosis Penyakit" required></textarea>
                </div>
                <div class="col-md-6">
                    <textarea name="tindakan" class="form-control" placeholder="Tindakan Medis" required></textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan Rekam Medis</button>
                </div>
            </div>
        </form>
    </div>

    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-primary">
            <tr>
                <th>Tanggal</th>
                <th>Nama Pasien</th>
                <th>Dokter Pemeriksa</th>
                <th>Diagnosis</th>
                <th>Tindakan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Gabungkan tabel rekam_medis, pasien, dan dokter biar muncul namanya, bukan cuma ID-nya
            $sql = "SELECT rekam_medis.*, pasien.nama_pasien, dokter.nama_dokter 
                    FROM rekam_medis 
                    JOIN pasien ON rekam_medis.id_pasien = pasien.id_pasien 
                    JOIN dokter ON rekam_medis.id_dokter = dokter.id_dokter 
                    ORDER BY tanggal_periksa DESC";
            $data = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><?= $row['tanggal_periksa'] ?></td>
                    <td><?= $row['nama_pasien'] ?></td>
                    <td><?= $row['nama_dokter'] ?></td>
                    <td><?= $row['diagnosis'] ?></td>
                    <td><?= $row['tindakan'] ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_rekam'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus rekam medis ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html> 
