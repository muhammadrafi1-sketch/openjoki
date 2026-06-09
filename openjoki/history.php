<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM riwayat_joki ORDER BY tanggal_selesai DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Joki - DeltaForce Boost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Riwayat Joki Selesai</h3>
        <a href="dashboard_admin.php" class="btn btn-secondary btn-sm">⬅ Kembali ke Dashboard</a>
    </div>

    <table class="table table-dark table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemesan</th>
                <th>Rank Awal</th>
                <th>Rank Tujuan</th>
                <th>Note</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['nama_pemesan']}</td>
                        <td>{$row['rank_awal']}</td>
                        <td>{$row['rank_tujuan']}</td>
                        <td>{$row['note']}</td>
                        <td>{$row['tanggal_selesai']}</td>
                      </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
