<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id_user = '$id_user' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - Delta Force</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at center, #0f0f0f, #000);
            color: white;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        .card {
            background-color: #111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,255,136,0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,255,136,0.08);
        }
        .table {
            color: white;
        }
        .table thead {
            background-color: #00ff8844;
        }
        .badge {
            font-size: 0.9rem;
            padding: 8px 12px;
        }
        .badge-pending { background: #ffc107; color: #000; }
        .badge-proses { background: #0dcaf0; }
        .badge-selesai { background: #00ff88; color: #000; }
        .badge-dibatalkan { background: #dc3545; }
        h2 {
            color: #00ff88;
            text-shadow: 0 0 10px #00ff88;
            font-weight: 700;
        }
        .btn-outline-light {
            border-radius: 10px;
            border-width: 2px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h2>Status Pesanan Anda</h2>
        <p class="text-secondary">Lihat progres dan status pesanan joki yang sudah Anda buat.</p>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pemesan</th>
                        <th>Rank Awal</th>
                        <th>Rank Tujuan</th>
                        <th>Catatan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $badge = '';
                            switch ($row['status']) {
                                case 'pending': $badge = '<span class="badge badge-pending">Pending</span>'; break;
                                case 'proses': $badge = '<span class="badge badge-proses">Sedang Dikerjakan</span>'; break;
                                case 'selesai': $badge = '<span class="badge badge-selesai">Selesai</span>'; break;
                                case 'dibatalkan': $badge = '<span class="badge badge-dibatalkan">Dibatalkan</span>'; break;
                                default: $badge = '<span class="badge bg-secondary">Unknown</span>'; break;
                            }

                            echo "<tr>
                                    <td>{$no}</td>
                                    <td>{$row['nama_pemesan']}</td>
                                    <td>{$row['rank_awal']}</td>
                                    <td>{$row['rank_tujuan']}</td>
                                    <td>{$row['note']}</td>
                                    <td>$badge</td>
                                    <td>" . date('d M Y H:i', strtotime($row['created_at'])) . "</td>
                                  </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada pesanan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard_user.php" class="btn btn-outline-light px-4">← Kembali ke Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
