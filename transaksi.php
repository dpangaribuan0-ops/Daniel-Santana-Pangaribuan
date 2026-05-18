<?php 
include 'koneksi.php'; 

// Logika Simpan Transaksi [cite: 110-119]
if(isset($_POST['bayar'])) {
    $id_pasien = $_POST['id_pasien'];
    $tgl = date('Y-m-d');
    $id_obat = $_POST['id_obat'];
    $jumlah = $_POST['jumlah'];

    // 1. Ambil harga obat dari database [cite: 105]
    $query_obat = mysqli_query($conn, "SELECT harga FROM obat WHERE id_obat = '$id_obat'");
    $data_obat = mysqli_fetch_array($query_obat);
    $harga_satuan = $data_obat['harga'];
    $subtotal = $harga_satuan * $jumlah;

    // 2. Input ke tabel transaksi utama [cite: 110-114]
    mysqli_query($conn, "INSERT INTO transaksi (id_pasien, tanggal_transaksi, total_biaya) VALUES ('$id_pasien', '$tgl', '$subtotal')");
    $id_transaksi_baru = mysqli_insert_id($conn);

    // 3. Input ke detail transaksi [cite: 123-128]
    mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_obat, jumlah, subtotal) VALUES ('$id_transaksi_baru', '$id_obat', '$jumlah', '$subtotal')");

    // 4. Potong stok obat otomatis [cite: 35, 104]
    mysqli_query($conn, "UPDATE obat SET stok = stok - $jumlah WHERE id_obat = '$id_obat'");

    header("Location: transaksi.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Pembayaran - Klinik Sehat Sentosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3">⬅️ Kembali</a>
    <h2 class="mb-4">💰 Kasir / Pembayaran Obat</h2>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Pasien</label>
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
                    <label class="form-label">Obat yang Dibeli</label>
                    <select name="id_obat" class="form-select" required>
                        <?php
                        $o = mysqli_query($conn, "SELECT id_obat, nama_obat, harga FROM obat WHERE stok > 0");
                        while($ro = mysqli_fetch_array($o)) {
                            echo "<option value='".$ro['id_obat']."'>".$ro['nama_obat']." (Rp ".number_format($ro['harga']).")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" name="bayar" class="btn btn-warning w-100">Proses Bayar</button>
                </div>
            </div>
        </form>
    </div>

    [cite_start]<h4 class="mb-3">Riwayat Transaksi Terakhir [cite: 36]</h4>
    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-warning">
            <tr>
                <th>Tanggal</th><th>Pasien</th><th>Obat</th><th>Qty</th><th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT t.*, p.nama_pasien, o.nama_obat, d.jumlah 
                    FROM transaksi t
                    JOIN pasien p ON t.id_pasien = p.id_pasien
                    JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
                    JOIN obat o ON d.id_obat = o.id_obat
                    ORDER BY t.id_transaksi DESC";
            $res = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_array($res)) { ?>
                <tr>
                    <td><?= $row['tanggal_transaksi'] ?></td>
                    <td><?= $row['nama_pasien'] ?></td>
                    <td><?= $row['nama_obat'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($row['total_biaya'], 0, ',', '.') ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
