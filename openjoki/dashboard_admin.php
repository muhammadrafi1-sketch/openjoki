<?php
include 'koneksi.php';

requireAdmin();

$query = "SELECT * FROM pesanan ORDER BY created_at DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Delta Joki</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #e6edf3;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #161b22;
            border-bottom: 2px solid #30363d;
        }
        .navbar-brand {
            font-weight: bold;
            color: #58a6ff !important;
        }
        .card {
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        .table {
            color: #e6edf3;
        }
        .table th {
            color: #58a6ff;
        }
        .btn {
            border-radius: 8px;
        }
        .btn-primary {
            background-color: #238636;
            border: none;
        }
        .btn-danger {
            background-color: #da3633;
            border: none;
        }
        .btn-warning {
            background-color: #f1e05a;
            border: none;
            color: black;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            text-transform: capitalize;
        }
        .status-pending {
            background-color: #f39c12;
            color: #fff;
        }
        .status-proses {
            background-color: #2980b9;
            color: #fff;
        }
        .status-selesai {
            background-color: #27ae60;
            color: #fff;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Ggiejoki Admin</a>
            <div class="d-flex">
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-4">
        <h3 class="text-center mb-4">📋 Daftar Pesanan Joki</h3>
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Pemesan</th>
                            <th>Rank Awal</th>
                            <th>Rank Tujuan</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_pemesan']); ?></td>
                            <td><?= htmlspecialchars($row['rank_awal']); ?></td>
                            <td><?= htmlspecialchars($row['rank_tujuan']); ?></td>
                            <td><?= htmlspecialchars($row['note']); ?></td>
                            <td>
                                <span class="status-badge 
                                    <?= $row['status'] == 'pending' ? 'status-pending' : ($row['status'] == 'proses' ? 'status-proses' : 'status-selesai'); ?>">
                                    <?= ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td><?= date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                            <td>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <a href="update_status.php?id=<?= $row['id_pesanan']; ?>&status=proses" class="btn btn-warning btn-sm">Proses</a>
                                <?php elseif ($row['status'] == 'proses'): ?>
                                    <a href="update_status.php?id=<?= $row['id_pesanan']; ?>&status=selesai" class="btn btn-success btn-sm">Selesai</a>
                                <?php endif; ?>
                                <a href="hapus_pesanan.php?id=<?= $row['id_pesanan']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus pesanan ini?');">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($result) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada pesanan masuk</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
